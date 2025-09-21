<?php

use Illuminate\Support\Facades\Auth;

/** get logged in user */

if (!function_exists('user')) {
    function user()
    {
        return Auth::guard('web')->user();
    }
}

/** get logged in admin */

if (!function_exists('admin')) {
    function admin()
    {
        return Auth::guard('web')->user();
    }
}

/** get pending kyc count */
if (!function_exists('setSidebarActive')) {
    function setSidebarActive(array $routes): ?string
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return 'active';
            }
        }

        return null;
    }
}


/** Check if product have discount */
function checkDiscount($product)
{
    //$currentDate = date('Y-m-d');

    if (is_object($product) && $product->offer_price > 0) {
        return true;
    }

    return false;
}




/** Calculate discount percent */

function calculateDiscountPercent($originalPrice, $discountPrice)
{
    $discountAmount = $originalPrice - $discountPrice;
    $discountPercent = ($discountAmount / $originalPrice) * 100;

    return round($discountPercent);
}


/** get total cart amount */

function getCartTotal()
{
    $total = 0;
    foreach (\Cart::content() as $product) {
        $total += (floatval($product->price) + floatval($product->options->variants_total)) * floatval($product->qty);
    }
    return $total;
}

/** get payable total amount */
function getMainCartTotal()
{
    if (Session::has('coupon')) {
        $coupon = Session::get('coupon');
        $subTotal = getCartTotal();
        if ($coupon['discount_type'] === 'amount') {
            $total = $subTotal - $coupon['discount'];
            return $total;
        } elseif ($coupon['discount_type'] === 'percent') {
            $discount = $subTotal - ($subTotal * $coupon['discount'] / 100);
            $total = $subTotal - $discount;
            return $total;
        }
    } else {
        return getCartTotal();
    }
}



/** get selected shipping fee from session */
function getShppingFee()
{
    // if (Session::has('shipping_method')) {
    //     return Session::get('shipping_method')['cost'];
    // } else {
    //     return 0;
    // }

    // If you want to calculate shipping based on cart total
    $cartTotal = getCartTotal();
    
    // Example: Free shipping for orders over $100, otherwise $10
    if ($cartTotal >= 100) {
        return 0;
    } else {
        return 4;
    }

   

    }


/** get payable amount */
function getFinalPayableAmount()
{
    return getMainCartTotal() + getShppingFee();
}

/** lemit text */

function limitText($text, $limit = 20)
{
    return \Str::limit($text, $limit);
}
