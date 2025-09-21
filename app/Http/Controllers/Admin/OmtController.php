<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OmtSetting;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class OmtController extends Controller
{
      function index(): View
    {
        return view('admin.payment-settings.sections.omt');
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => ['required', 'integer'],
            
        ]);

        OmtSetting::updateOrCreate(
            ['id' => $id],
            [
                'status' => $request->status,
            ]
        );

        NotificationService::UPDATED();
        return redirect()->back();
    }
}
