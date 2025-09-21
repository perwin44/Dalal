<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class OrderController extends Controller
{
    function index(): View
    {
        $orders = Order::with(['user:id,name', 'transaction', 'orderProducts'])->paginate(25);
        return view('admin.order.index',compact('orders'));
    }

    function show(string $id) : View
    {
        $order = Order::findOrFail($id);
        return view('admin.order.show', compact('order'));     
    }

     public function destroy(string $id)
    {
        $order = Order::findOrFail($id);

        // delete order products
        $order->orderProducts()->delete();
        // delete transaction
        $order->transaction()->delete();

        $order->delete();
        NotificationService::DELETED();

        return response(['status' => 'success', 'message' => 'Deleted successfully!']);
    }

     public function changeOrderStatus(Request $request)
    {
        $order = Order::findOrFail($request->id);
        $order->order_status = $request->status;
        $order->save();

        // NotificationService::ORDER();
        return response(['status' => 'success', 'message' => 'Updated Order Status']);
    }

    public function changePaymentStatus(Request $request)
    {
        $paymentStatus = Order::findOrFail($request->id);
        $paymentStatus->payment_status = $request->status;
        $paymentStatus->save();

        // NotificationService::Payment();
        return response(['status' => 'success', 'message' => 'Updated Payment Status Successfully']);
    }
}
