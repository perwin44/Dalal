<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariantItem;
use App\Models\ShippingRule;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Gloudemans\Shoppingcart\Facades\Cart;

class CartController extends Controller
{
    public function cartDetails()
    {
        $cartItems = Cart::content();

        if (count($cartItems) === 0) {
            //Session::forget('coupon');
            NotificationService::CART();
            return redirect()->route('home');
        }

         $shippingMethods = ShippingRule::where('status', 1)->get();

        return view('frontend.pages.cart-detail', compact('cartItems','shippingMethods'));
    }

    /** Add item to cart */
    public function addToCart(Request $request)
    {

        $product = Product::findOrFail($request->product_id);

        // check product quantity
        if ($product->qty === 0) {
            return response(['status' => 'error', 'message' => 'Product stock out']);
        } elseif ($product->qty < $request->qty) {
            return response(['status' => 'error', 'message' => 'Quantity not available in our stock']);
        }

        $variants = [];
        $variantTotalAmount = 0;

        if ($request->has('variants_items')) {
            foreach ($request->variants_items as $item_id) {
                $variantItem = ProductVariantItem::find($item_id);
                $variants[$variantItem->productVariant->name]['name'] = $variantItem->name;
                $variants[$variantItem->productVariant->name]['price'] = $variantItem->price;
                $variantTotalAmount += $variantItem->price;
            }
        }


        /** check discount */
        $productPrice = 0;

        if (checkDiscount($product)) {
            $productPrice = $product->offer_price;
        } else {
            $productPrice = $product->price;
        }

        $cartData = [];
        $cartData['id'] = $product->id;
        $cartData['name'] = $product->name;
        $cartData['qty'] = $request->qty;
        $cartData['price'] = $productPrice;
        $cartData['weight'] = 10;
        $cartData['options']['variants'] = $variants;
        $cartData['options']['variants_total'] = $variantTotalAmount;
        $cartData['options']['image'] = $product->image;
        $cartData['options']['offer_price'] = $product->offer_price;
        $cartData['options']['slug'] = $product->slug;

        Cart::add($cartData);

        // NotificationService::CART1();

        return response()->json([
            'message' => 'Added to cart successfully!',
            'status' => 'success',
        ]);
        // return response(['message' =>'Added to cart successfully!','status' => 'success']);
    }


    /** Update product quantity */
    public function updateProductQty(Request $request)
    {
        try {
            // Log the incoming request data for debugging
            \Log::info('Cart update request data:', $request->all());
            \Log::info('Quantity type: ' . gettype($request->quantity));
            \Log::info('Quantity value: ' . $request->quantity);
            \Log::info('Raw input: ' . file_get_contents('php://input'));
            \Log::info('Request method: ' . $request->method());
            \Log::info('Content type: ' . $request->header('Content-Type'));
            \Log::info('All headers: ' . json_encode($request->headers->all()));

            // Pre-process the quantity to ensure it's numeric
            $rawQuantity = $request->quantity;
            if (is_string($rawQuantity)) {
                $rawQuantity = trim($rawQuantity);
            }

            // Manual validation for quantity
            if (empty($rawQuantity) || !is_numeric($rawQuantity) || $rawQuantity < 1) {
                return response(['status' => 'error', 'message' => 'Invalid quantity value'], 422);
            }

            // Convert quantity to integer to ensure it's the right type
            $quantity = (int) $rawQuantity;

            // Get cart item
            $cartItem = Cart::get($request->rowId);
            if (!$cartItem) {
                return response(['status' => 'error', 'message' => 'Cart item not found'], 404);
            }

            $productId = $cartItem->id;
            $product = Product::findOrFail($productId);

            // check product quantity
            if ($product->qty === 0) {
                return response(['status' => 'error', 'message' => 'Product stock out']);
            } elseif ($product->qty < $quantity) {
                return response(['status' => 'error', 'message' => 'Quantity not available in our stock']);
            }

            Cart::update($request->rowId, $quantity);
            $productTotal = $this->getProductTotal($request->rowId);

            return response(['status' => 'success', 'message' => 'Product Quantity Updated!', 'product_total' => $productTotal]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error: ' . json_encode($e->errors()));
            $errorMessages = collect($e->errors())->flatten()->implode(', ');
            return response(['status' => 'error', 'message' => 'Validation failed: ' . $errorMessages], 422);
        } catch (\Exception $e) {
            \Log::error('Cart quantity update error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response(['status' => 'error', 'message' => 'An error occurred while updating quantity: ' . $e->getMessage()], 500);
        }
    }

    /** get product total */
    public function getProductTotal($rowId)
    {
        $product = Cart::get($rowId);
        $variantsTotal = isset($product->options->variants_total) ? $product->options->variants_total : 0;
        $total = ($product->price + $variantsTotal) * $product->qty;
        return $total;
    }

    /** get cart total amount */
    public function cartTotal()
    {
        $total = 0;
        foreach (Cart::content() as $product) {
            $total += $this->getProductTotal($product->rowId);
        }

        return $total;
    }

    /** clear all cart products */
    public function clearCart()
    {
        Cart::destroy();

        return response(['status' => 'success', 'message' => 'Cart cleared successfully']);
    }

    /** Remove product form cart */
    public function removeProduct($rowId)
    {
        Cart::remove($rowId);
        NotificationService::REMOVE();
        // toastr('Product removed succesfully!', 'success');
        return redirect()->back();
    }

    /** Get cart count */
    public function getCartCount()
    {
        return Cart::content()->count();
    }

    /** Get all cart products */
    public function getCartProducts()
    {
        return Cart::content();
    }

}
