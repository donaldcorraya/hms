<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'image',
        'nid',
        'flat_id',
        'house_id',
        'move_in_date',
        'move_out_date',
    ];

    public function house()
    {
        return $this->belongsTo(House::class);
    }

    public function rents()
    {
        return $this->hasMany(Rent::class);
    }


    public function flat()
    {
        return $this->hasMany(FlatModel::class, 'tenant_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function balances()
    {
        return $this->hasMany(Balance::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the current balance for this tenant
     */
    public function getCurrentBalance()
    {
        $credits = $this->balances()->where('type', 'credit')->sum('amount');
        $debits = $this->balances()->where('type', 'debit')->sum('amount');
        
        return $credits - $debits;
    }

    
}