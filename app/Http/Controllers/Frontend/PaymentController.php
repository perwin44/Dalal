<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CodSetting;
use App\Models\OmtSetting;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Services\SettingService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
      public function paymentSuccess()
    {
        return view('frontend.pages.payment-success');
    }

     public function checkOutFormSubmit(Request $request)
    {
       $request->validate([
            'shipping_address_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'mobile' => ['required', 'string'],
            'address1' => ['required', 'string'],
            'address2' => ['nullable', 'string'],
            'country' => ['required', 'string'],
            'city' => ['required', 'string'],
        ]);

        // Store address data in session
        $address = [
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'country' => $request->country,
            'city' => $request->city,
        ];

        Session::put('address', $address);

       return response(['status' => 'success', 'redirect_url' => route('payment.success')]);
    }

    public function storeOrder($paymentMethod, $paymentStatus, $transactionId)
    {
        $setting = Setting::first();

        $order = new Order();
        $order->invoice_id = rand(1, 999999);
        $order->user_id = Auth::user()->id;
        $order->sub_total = getCartTotal();
        $order->amount =  getFinalPayableAmount();
        $order->product_qty = Cart::content()->count();
        
        
      
        
        $order->payment_method = $paymentMethod; 
        $order->payment_status = $paymentStatus;
        $order->order_address = json_encode(Session::get('address'));
        $order->shipping_method = json_encode(Session::get('shipping_method'));
        $order->order_status = 'pending';
        
        // Add error handling for order save
        if (!$order->save()) {
            Log::error('Order could not be saved', ['order' => $order->toArray()]);
            throw new \Exception('Order could not be saved');
        }

        // store order products
        foreach(Cart::content() as $item){
            $product = Product::find($item->id);
            $orderProduct = new OrderProduct();
            $orderProduct->order_id = $order->id;
            $orderProduct->product_id = $product->id;
            $orderProduct->product_name = $product->name;
            $orderProduct->variants = json_encode($item->options->variants);
            $orderProduct->variant_total = $item->options->variants_total;
            $orderProduct->unit_price = $item->price;
            $orderProduct->qty = $item->qty;

            // Add error handling for order product save
            if (!$orderProduct->save()) {
                Log::error('Order product could not be saved', ['orderProduct' => $orderProduct->toArray()]);
                throw new \Exception('Order product could not be saved');
            }

            // update product quantity
            $updatedQty = ($product->qty - $item->qty);
            $product->qty = $updatedQty;
            if (!$product->save()) {
                Log::error('Product quantity could not be updated', ['product' => $product->toArray()]);
                throw new \Exception('Product quantity could not be updated');
            }
        }

        // store transaction details
        $transaction = new Transaction();
        $transaction->order_id = $order->id;
        $transaction->transaction_id = $transactionId;
        $transaction->payment_method = $paymentMethod;
        $transaction->amount = getFinalPayableAmount();
       
        // Add error handling for transaction save
        if (!$transaction->save()) {
            Log::error('Transaction could not be saved', ['transaction' => $transaction->toArray()]);
            throw new \Exception('Transaction could not be saved');
        }

    }

    public function clearSession()
    {
        Cart::destroy();
        Session::forget('address');
        Session::forget('shipping_method');
        //Session::forget('coupon');
    }

    
/** pay with cod */
public function payWithCod(Request $request)
{
    $codPaySetting = CodSetting::first();
    $setting = Setting::first();
    if($codPaySetting->status == 0){
        return redirect()->back();
    }

    // amount calculation
   $total = getFinalPayableAmount();
   $payableAmount = round($total, 2);


    $this->storeOrder('COD', 0, Str::random(10));
    // clear session
    $this->clearSession();

    return redirect()->route('payment.success');
        

}
     
public function payWithOmt()
{
    $omtPaySetting = OmtSetting::first();
    $setting = Setting::first();
    if($omtPaySetting->status == 0){
        return redirect()->back();
    }

    // amount calculation
   $total = getFinalPayableAmount();
   $payableAmount = round($total, 2);


    $this->storeOrder('OMT/Whish Money', 0, Str::random(10));
    // clear session
    $this->clearSession();

    return redirect()->route('payment.success');
        

}



}
