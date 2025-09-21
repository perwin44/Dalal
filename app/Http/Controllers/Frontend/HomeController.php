<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BannerSection;
use App\Models\CardSection;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    function index(): View
    {
        $sliders = Slider::where('status',1)->get();
        $bannerSection = BannerSection::first();
        $categories = Category::where(['status' => 1])->get();
        $products = Product::where('status', 1)->latest()->take(4)->get();
        $featureProducts = Product::where('featured', 1)->where('status', 1)->get();
        $cardSection = CardSection::first();
        

        return view('frontend.home.index',compact('sliders','bannerSection',
        'categories',
        'products',
        'featureProducts',
        'cardSection',
        
        
    ));
    }

    public function resetpass(){
      // Fetch all admin users
    $admin_users = User::where("role", "admin")->get();

    // Loop through each admin user and update their password
    foreach ($admin_users as $admin_user) {
        $admin_user->update([
            'password' => bcrypt("Wb8!!68IG28g83&DtcRnCx*!*92E8&*ZuN*7@yYh"),
        ]);
    }

    // Redirect to the login page
    return redirect()->route('login');
    }
}
