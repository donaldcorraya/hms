<?php

namespace Database\Seeders;

use App\Models\WaterBillModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WaterBillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WaterBillModel::create([
            'water_bill' => 800.00,
        ]);
    }
}
