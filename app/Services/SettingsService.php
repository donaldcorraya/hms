<?php

namespace App\Services;

class SettingsService
{
    /**
     * Create a new class instance.
     */
    public function waterBillUpdate($data ,$query)
    {
        $query->update(collect($data)->toArray());
    }
}
