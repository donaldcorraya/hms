<?php

namespace App\Http\Controllers;

use App\Http\Requests\TenantRequest;
use App\Models\ElectricMeterMonthlyBill;
use App\Models\FlatModel;
use App\Models\House;
use App\Models\Tenant;
use App\Services\TenantService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    protected TenantService $service;

    function __construct(TenantService $service){
        $this->service = $service;
    }

    public function index()
    {
        $tenants = Tenant::with('house')->with('flat')->where('is_active', 1)->paginate(10); 
        return view('backend.tenant.index', compact('tenants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $houses = House::all();
        $flats = collect(); // Empty collection, flats will be loaded via AJAX
        return view('backend.tenant.create', compact('houses', 'flats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TenantRequest $request)
    {
        try{
            $this->service->add($request->validated());            
            return redirect()->route('tenants.index')->with('message', 'Added');
        }catch(Exception $e){            
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tenant $tenant)
    {
        try {
            $tenant->load(['house', 'flat', 'rents' => function($query) {
                $query->orderBy('month', 'desc');
            }, 'transactions' => function($query) {
                $query->orderBy('payment_date', 'desc')->limit(10);
            }]);
            
            return view('backend.tenant.show', compact('tenant'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tenant $tenant)
    {
        try{
            $tenant->load(['house']);
            $houses = House::orderBy('name')->get();        
            $flats = FlatModel::where('is_active', 0)
                        ->orWhere(function ($query) use ($tenant) {
                    $query->where('id', $tenant->flat_id)
                        ->where('is_active', 1);})
                        ->get();
        
            return view('backend.tenant.edit', compact('tenant', 'houses', 'flats'));
        }catch(Exception $e){
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TenantRequest $request, Tenant $tenant)
    {        

        try {
            $this->service->update($request->validated(), $tenant);            
            return redirect()->route('tenants.index')->with('success', 'Modified');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tenant $tenant)
    {
        $this->service->delete($tenant);
        return redirect()->route('tenants.index')->with('success', 'Deleted');
    }

    /**
     * Get available flats for a specific house
     */
    public function getAvailableFlats($house_id)
    {
        try {
            $flats = FlatModel::where('house_id', $house_id)
                ->where('is_active', 1)
                ->whereNull('tenant_id')
                ->get(['id', 'name', 'description']);
            
            return response()->json([
                'success' => true,
                'flats' => $flats
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getTenentFlatDetails(FlatModel $id){

        //dd($id->getElectricityMonthlyBill->month_year);
        $id->load('getElectricityMonthlyBill');
        if (!$id) {
            return response()->json([
                'success' => false,
                'message' => 'Tenant not found.'
            ], 404);
        }

       
        return response()->json([
            'success' => true,
            'data' => [
                'monthly_rent' => $id->monthly_rent,
                'electric_meter_id' => $id->id,
            ]
        ]);
    }


    public function getMonthlyBill(Request $request)
{
        $meterId = $request->query('electricMeterId');
        $month = $request->query('month');

        
        $result = ElectricMeterMonthlyBill::where('month_year', $month)->where('electric_meter_id', $meterId)->first();
        
        if($result){
            
            return response()->json([
                'data' => [
                    'monthly_bill' => $result->monthly_bill,
                ]
            ]);  
        }

        
        return response()->json([
            'success' => false,
            'message' => 'Not found.'
        ], 404);

        
    }

    /**
     * Adjust tenant balance (manual adjustment)
     */
    public function adjustBalance(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:500',
            'transaction_reference' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Check if trying to debit more than available balance
            if ($validated['type'] === 'debit') {
                $currentBalance = $tenant->getCurrentBalance();
                if ($validated['amount'] > $currentBalance) {
                    throw new Exception('Cannot deduct ' . number_format($validated['amount'], 2) . ' BDT. Available balance is only ' . number_format($currentBalance, 2) . ' BDT.');
                }
            }

            // Create balance entry
            $tenant->balances()->create([
                'amount' => $validated['amount'],
                'type' => $validated['type'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'description' => $validated['description'],
                'source' => 'manual_adjustment',
                'created_by' => auth()->id()
            ]);

            DB::commit();

            $message = $validated['type'] === 'credit' 
                ? 'Balance of ' . number_format($validated['amount'], 2) . ' BDT has been added successfully.'
                : 'Balance of ' . number_format($validated['amount'], 2) . ' BDT has been deducted successfully.';

            return redirect()->route('tenants.show', $tenant->id)
                ->with('success', $message);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}
