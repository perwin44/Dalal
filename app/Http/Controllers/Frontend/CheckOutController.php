<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ShippingRule;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;

class CheckOutController extends Controller
{
     public function index()
    {
        $user = auth()->user();

        $cartItems = Cart::content();
          if (count($cartItems) === 0) {
            //Session::forget('coupon');
            NotificationService::CART();
            return redirect()->route('home');
        }

        $products = Product::withAvg('reviews', 'rating')
            ->withCount('reviews')->with(['variants', 'category', 'productImageGalleries'])
            ->where(['status' => 1, 'is_approved' => 1]);
        $shippingMethods = ShippingRule::where('status', 1)->get();
        return view('frontend.pages.checkout', compact( 'shippingMethods','user','products'));
    }



    public function checkOutFormSubmit(Request $request)
    {
       $request->validate([
        'shipping_method_id' => ['required', 'integer'],
       ]);

       $shippingMethod = ShippingRule::findOrFail($request->shipping_method_id);
       if($shippingMethod){
           Session::put('shipping_method', [
                'id' => $shippingMethod->id,
                'name' => $shippingMethod->name,
                'type' => $shippingMethod->type,
                'cost' => $shippingMethod->cost
           ]);
       }
    //    $address = UserAddress::findOrFail($request->shipping_address_id)->toArray();
    //    if($address){
    //        Session::put('address', $address);
    //    }

       return response(['status' => 'success', 'redirect_url' => route('checkout')]);
    }
}
