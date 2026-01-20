<?php

namespace App\Services;

use App\Models\ElectricMeterMonthlyBill;
use App\Models\Rent;
use App\Models\Tenant;
use App\Models\Transaction;
use App\Models\WaterBillModel;
use Exception;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    /**
     * Create a new transaction and update related bill statuses
     */
    public function createTransaction(array $data): Transaction
    {
        DB::beginTransaction();
        
        try {
            // Create the transaction
            $transaction = Transaction::create($data);
            
            // Update rent status to paid
            $rent = Rent::where('tenant_id', $data['tenant_id'])
                ->where('month', $data['month'])
                ->first();
            
            if ($rent) {
                $rent->update([
                    'status' => 'paid',
                    'payment_date' => $data['payment_date'],
                ]);
            }
            
            // Update electric bill status for all flats of this tenant
            if ($data['electric_bill'] > 0) {
                $tenant = Tenant::with('flat.electricityBills')->find($data['tenant_id']);
                
                if ($tenant && $tenant->flat) {
                    foreach ($tenant->flat as $flat) {
                        if ($flat->electricityBills) {
                            // Update electric bill for this flat and month
                            ElectricMeterMonthlyBill::where('electric_meter_id', $flat->electricityBills->id)
                                ->where('month_year', $data['month']) // Month is in Y-m format (e.g., 2026-01)
                                ->update([
                                    'payment_status' => 'paid',
                                    'paid_date' => $data['payment_date']
                                ]);
                        }
                    }
                }
            }
            
            // Update water bill status if exists
            if ($data['water_bill'] > 0) {
                $waterBill = WaterBillModel::where('month_year', $data['month']) // Month is in Y-m format
                    ->where('tenant_id', $data['tenant_id'])
                    ->first();
                
                if ($waterBill) {
                    $waterBill->update([
                        'payment_status' => 'paid',
                        'paid_date' => $data['payment_date']
                    ]);
                }
            }
            
            DB::commit();
            return $transaction;
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Failed to create transaction: ' . $e->getMessage());
        }
    }
    
    /**
     * Get transaction statistics for a tenant
     */
    public function getTenantTransactionStats($tenantId)
    {
        return [
            'total_paid' => Transaction::where('tenant_id', $tenantId)
                ->where('status', 'paid')
                ->sum('total_amount'),
            'total_transactions' => Transaction::where('tenant_id', $tenantId)->count(),
            'last_payment' => Transaction::where('tenant_id', $tenantId)
                ->where('status', 'paid')
                ->latest('payment_date')
                ->first(),
        ];
    }
    
    /**
     * Get monthly transaction summary
     */
    public function getMonthlyTransactionSummary($month)
    {
        return Transaction::where('month', $month)
            ->selectRaw('
                SUM(house_rent) as total_house_rent,
                SUM(electric_bill) as total_electric_bill,
                SUM(water_bill) as total_water_bill,
                SUM(gas_bill) as total_gas_bill,
                SUM(others) as total_others,
                SUM(total_amount) as total_amount,
                COUNT(*) as transaction_count
            ')
            ->first();
    }
}
