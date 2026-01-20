<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'tenant_id',
        'house_id',
        'flat_id',
        'month',
        'house_rent',
        'electric_bill',
        'water_bill',
        'gas_bill',
        'others',
        'total_amount',
        'payment_date',
        'payment_method',
        'status',
        'transaction_reference',
        'note',
    ];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function flat()
    {
        return $this->belongsTo(FlatModel::class, 'flat_id');
    }
}
