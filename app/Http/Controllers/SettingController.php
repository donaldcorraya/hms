<?php

namespace App\Http\Controllers;

use App\Http\Requests\WaterBillRequest;
use App\Models\WaterBillModel;
use App\Services\SettingsService;
use Exception;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected SettingsService $service;

    function __construct(SettingsService $service)
    {
        $this->service = $service;
    }

    public function getWaterBill(){
        $bill = WaterBillModel::first();
        return view('backend.setting.waterBill', compact('bill'));
    }

    public function editWaterBill(WaterBillRequest $request, WaterBillModel $id){
        
        try{
            $this->service->waterBillUpdate($request->validated(), $id);
            return redirect()->route('water.bill')->with('message', 'Modified');
        }catch(Exception $e){
            return redirect()->back();
        }
    }
}
