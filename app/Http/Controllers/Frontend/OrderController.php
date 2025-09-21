<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
     function index() : View
    {
        $purchases = Order::where('user_id', user()->id)->paginate(25);
        return view('frontend.dashboard.order.index', compact('purchases'));     
    }

    function show(string $id) : View
    {
        $purchaseItem = Order::findOrFail($id);
        return view('frontend.dashboard.order.show', compact('purchaseItem'));
    }

    function transactions() : View
    {
        $transactions = Transaction::whereHas('order', function($query) {
                $query->where('user_id', user()->id);
                })->latest()->paginate(25);
        return view('frontend.dashboard.order.transaction', compact('transactions'));
    }

}
