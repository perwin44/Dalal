<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodSetting;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class CodSettingController extends Controller
{

     function index(): View
    {
        return view('admin.payment-settings.sections.cod');
    }
     public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => ['required', 'integer'],
            
        ]);

        CodSetting::updateOrCreate(
            ['id' => $id],
            [
                'status' => $request->status,
            ]
        );

        NotificationService::UPDATED();
        return redirect()->back();
    }
}
