<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodSetting;
use App\Models\OmtSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        
        $codSetting = CodSetting::first();
        $omtSetting = OmtSetting::first();

        return view('admin.payment-settings.index', compact( 'codSetting','omtSetting'));
    }
}
