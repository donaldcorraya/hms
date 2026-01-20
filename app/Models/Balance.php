<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Balance extends Model
{
    protected $fillable = [
        'tenant_id',
        'amount',
        'type',
        'transaction_reference',
        'description',
        'source',
        'created_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2'
    ];

    /**
     * Get the tenant that owns the balance entry
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the user who created this balance entry
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
