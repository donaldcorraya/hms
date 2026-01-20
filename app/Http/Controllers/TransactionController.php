<?php

namespace App\Http\Controllers;

use App\Models\Balance;
use App\Models\ElectricMeterMonthlyBill;
use App\Models\Rent;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\WaterBillModel;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    protected TransactionService $service;

    public function __construct(TransactionService $service)
    {
        $this->service = $service;
    }

    /**
     * Show the payment form for a specific tenant
     */
    public function create(Tenant $tenant)
    {
        try {
            $tenant->load(['house', 'flat', 'rents']);
            
            // Generate available months (last 12 months + current month)
            $availableMonths = collect();
            $currentDate = now();
            
            // Generate months from tenant's move-in date or last 12 months
            $startDate = $tenant->move_in_date 
                ? \Carbon\Carbon::parse($tenant->move_in_date) 
                : $currentDate->copy()->subMonths(12);
            
            $monthDate = $startDate->copy();
            while ($monthDate <= $currentDate) {
                $monthKey = $monthDate->format('Y-m');
                $availableMonths->put($monthKey, $monthKey);
                $monthDate->addMonth();
            }
            
            // Sort in descending order (most recent first)
            $availableMonths = $availableMonths->sortKeysDesc();
            
            return view('backend.transaction.create', compact('tenant', 'availableMonths'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Get bill details for a specific month
     */
    public function getBillDetails(Request $request)
    {
        try {
            $tenantId = $request->tenant_id;
            $month = $request->month;
            
            $tenant = Tenant::with(['flat', 'house'])->findOrFail($tenantId);
            
            // Get house rent from flat's monthly_rent
            $houseRent = 0;
            if ($tenant->flat && $tenant->flat->count() > 0) {
                $houseRent = $tenant->flat->first()->monthly_rent ?? 0;
            }
            
            // Get electric bill
            $electricBill = 0;
            if ($tenant->flat->count() > 0) {
                foreach ($tenant->flat as $flat) {
                    // Get the electric meter for this flat
                    $electricMeter = $flat->electricityBills;
                    
                    if ($electricMeter) {
                        // Query using the correct electric_meter_id and month format (Y-m)
                        $electricBillRecord = ElectricMeterMonthlyBill::where('electric_meter_id', $electricMeter->id)
                            ->where('month_year', $month) // Month is already in Y-m format (e.g., 2026-01)
                            ->first();
                        
                        if ($electricBillRecord) {
                            $electricBill += $electricBillRecord->monthly_bill;
                        }
                    }
                }
            }
            
            // Get water bill (assuming there's a relationship or table for water bills)
            $waterBill = 0;
            $waterBillRecord = WaterBillModel::first(); // Adjust this query based on your actual structure
            if ($waterBillRecord) {
                $waterBill = $waterBillRecord->water_bill ?? 0;
            }
            
            $totalAmount = $houseRent + $electricBill + $waterBill;
            
            return response()->json([
                'success' => true,
                'house_rent' => $houseRent,
                'electric_bill' => $electricBill,
                'water_bill' => $waterBill,
                'gas_bill' => 0,
                'total_amount' => $totalAmount,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new transaction
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'house_id' => 'required|exists:houses,id',
            'flat_id' => 'nullable|exists:flats,id',
            'month' => 'required|string',
            'house_rent' => 'required|numeric|min:0',
            'electric_bill' => 'required|numeric|min:0',
            'water_bill' => 'required|numeric|min:0',
            'gas_bill' => 'required|numeric|min:0',
            'others' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'payment_amount' => 'required|numeric|min:0',
            'use_balance' => 'nullable|boolean',
            'balance_used' => 'nullable|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank,online',
            'transaction_reference' => 'nullable|string|max:255',
            'note' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();
            
            $tenant = Tenant::findOrFail($validated['tenant_id']);
            $totalAmount = $validated['total_amount'];
            $paymentAmount = $validated['payment_amount'];
            $useBalance = $request->boolean('use_balance');
            $balanceUsed = floatval($validated['balance_used'] ?? 0);
            
            // Calculate required amount after balance usage
            $requiredAmount = $totalAmount - $balanceUsed;
            
            // Validate payment amount (must be at least the required amount)
            if ($paymentAmount < $requiredAmount) {
                throw new Exception('Payment amount must be at least ' . number_format($requiredAmount, 2) . ' BDT. Underpayment is not allowed.');
            }
            
            // If balance is being used, create debit transaction
            if ($useBalance && $balanceUsed > 0) {
                $tenant->balances()->create([
                    'amount' => $balanceUsed,
                    'type' => 'debit',
                    'transaction_reference' => $validated['transaction_reference'] ?? null,
                    'description' => 'Balance used for payment - Month: ' . date('F Y', strtotime($validated['month'])),
                    'source' => 'payment_usage',
                    'created_by' => auth()->id()
                ]);
            }
            
            // Calculate overpayment (if any)
            $overpayment = $paymentAmount - $requiredAmount;
            
            // If there's overpayment, add to balance
            if ($overpayment > 0) {
                $tenant->balances()->create([
                    'amount' => $overpayment,
                    'type' => 'credit',
                    'transaction_reference' => $validated['transaction_reference'] ?? null,
                    'description' => 'Overpayment added to balance - Month: ' . date('F Y', strtotime($validated['month'])),
                    'source' => 'overpayment',
                    'created_by' => auth()->id()
                ]);
            }
            
            // Create the transaction record
            $transaction = $this->service->createTransaction($validated);
            
            DB::commit();
            
            $message = 'Payment transaction created successfully!';
            if ($overpayment > 0) {
                $message .= ' Overpayment of ' . number_format($overpayment, 2) . ' BDT has been added to tenant balance.';
            }
            
            return redirect()->route('tenants.show', $validated['tenant_id'])
                ->with('success', $message);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display all transactions
     */
    public function index()
    {
        $transactions = Transaction::with(['tenant', 'house', 'flat'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('backend.transaction.index', compact('transactions'));
    }

    /**
     * Display a specific transaction
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['tenant', 'house', 'flat']);
        return view('backend.transaction.show', compact('transaction'));
    }
}
