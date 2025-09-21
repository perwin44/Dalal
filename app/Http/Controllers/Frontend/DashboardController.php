<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    function index() : View{
        $purchaseCount = Order::where('user_id', user()->id)->count();
        
        $totalSpent  = Order::where('user_id', user()->id)->sum('amount');
        $totalItems = Order::where('user_id', user()->id)->count();
        $reviewCounts = ProductReview::where('user_id', Auth::user()->id)->count();
        $reviews = ProductReview::where('user_id', user()->id)->latest()->paginate(25);
        return view('frontend.dashboard.index',
        compact('reviews',
        'purchaseCount',
        'totalSpent',
        'totalItems',
        'reviewCounts'
    ));
    }
}
