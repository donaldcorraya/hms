<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterBillModel extends Model
{
    protected $table = 'water_bills';
    protected $primaryKey = 'id';
    protected $guarded =[];
}
