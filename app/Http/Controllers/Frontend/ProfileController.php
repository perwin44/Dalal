<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PasswordUpdateRequest;
use App\Http\Requests\Frontend\ProfileUpdateRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Traits\FileUpload;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService;

class ProfileController extends Controller
{
    use FileUpload;
    function  index() : View
    {
        $user = Auth::user();
        $purchaseCount = Order::where('user_id', user()->id)->count();
        return view('frontend.dashboard.profile.index', compact('user','purchaseCount'));
    }

    function update(ProfileUpdateRequest $request) : RedirectResponse
    {

        $user = Auth::user();
        if($request->hasFile('avatar')) {
            $avatarPath = $this->uploadFile($request->avatar);
            $user->avatar = $avatarPath;
        }
        $user->name = $request->name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->country = $request->country;
        $user->city = $request->city;
        $user->mobile = $request->mobile;
        $user->address1 = $request->address1;
        $user->address2 = $request->address2;
        $user->save();

        NotificationService::UPDATED();

        return redirect()->back();

    }


    function updatePassword(PasswordUpdateRequest $request) : RedirectResponse{
        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->save();

        NotificationService::UPDATED();

        return redirect()->back();
    }

}
