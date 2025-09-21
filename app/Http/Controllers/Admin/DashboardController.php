<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request){
        $todaysOrder = Order::whereDate('created_at', Carbon::today())->count();
        $todaysPendingOrder = Order::whereDate('created_at', Carbon::today())
        ->where('order_status', 'pending')->count();
        $orderCount = Order::count();
        $orders = Order::with(['user:id,name', 'transaction', 'orderProducts'])->latest()->limit(10)->get();

        $totalPendingOrders = Order::where('order_status', 'pending')->count();
        $totalCanceledOrders = Order::where('order_status', 'canceled')->count();
        $totalCompleteOrders = Order::where('order_status', 'delivered')->count();

        $todaysEarnings = Order::where('order_status','!=', 'canceled')
        ->where('payment_status',1)
        ->whereDate('created_at', Carbon::today())
        ->sum('sub_total');

        $monthEarnings = Order::where('order_status','!=', 'canceled')
        ->where('payment_status',1)
        ->whereMonth('created_at', Carbon::now()->month)
        ->sum('sub_total');
        //dd($monthEarnings);

        $yearEarnings = Order::where('order_status','!=', 'canceled')
        ->where('payment_status',1)
        ->whereYear('created_at', Carbon::now()->year)
        ->sum('sub_total');

        $totalReview = ProductReview::count();

        $totalUsers = User::where('role', 'user')->count();
        $totalCategories = Category::count();

            $year = $request->get('year', Carbon::now()->year);
            $years = Order::query()
            ->selectRaw('YEAR(created_at) as year')
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->pluck('year');

            $chartData = [
            'months' => $monthEarnings,
            'series' => [
                [
                    'name' => 'Total Sales',
                    'type' => 'column',
                    'data' => $totalCompleteOrders
                ],
                
                

            ],
            'year' => $year
        ];


        return view('admin.dashboard.index',compact('orderCount',
    'orders',
    'todaysOrder',
    'totalPendingOrders',
        'totalCanceledOrders',
        'totalCompleteOrders',
        'todaysEarnings',
        'monthEarnings',
        'yearEarnings',
        'totalReview',
        'totalCategories',
        'totalUsers',
        'todaysPendingOrder',
        'years',
        'chartData'


    ));
    }

    public function adminlogin()
    {
        return view('admin.auth.login');
    }
}
