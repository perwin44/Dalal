<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($product)
    {
        $product = Product::findOrFail($product);
        $variants = ProductVariant::where('product_id', $product->id)->paginate(10);
        return view('admin.product.product-variant.index', compact('product', 'variants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($product)
    {
        $product = Product::findOrFail($product);
        return view('admin.product.product-variant.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product' => ['integer', 'required'],
            'name' => ['required', 'max:200'],
            'status' => ['required']
        ]);

        $varinat = new ProductVariant();
        $varinat->product_id = $request->product;
        $varinat->name = $request->name;
        $varinat->status = $request->status;
        $varinat->save();

        NotificationService::CREATED();

        return redirect()->route('admin.products-variants.index', ['product' => $request->product]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($product, $variant)
    {
        $product = Product::findOrFail($product);
        $variant = ProductVariant::where('product_id', $product->id)
            ->where('id', $variant)
            ->firstOrFail();
        return view('admin.product.product-variant.edit', compact('variant', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $product, $variant)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'status' => ['required']
        ]);

        $variant = ProductVariant::where('product_id', $product)
            ->where('id', $variant)
            ->firstOrFail();
        $variant->name = $request->name;
        $variant->status = $request->status;
        $variant->save();

        NotificationService::UPDATED();

        return redirect()->route('admin.products-variants.index', ['product' => $variant->product_id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($product, $variant)
    {
        $variant = ProductVariant::where('product_id', $product)
            ->where('id', $variant)
            ->firstOrFail();
        // $variantItemCheck = ProductVariantItem::where('product_variant_id', $varinat->id)->count();
        // if($variantItemCheck > 0){
        //     return response(['status' => 'error', 'message' => 'This variant contain variant items in it delete the variant items first for delete this variant!']);
        // }

        try {
            $variant->delete();
            NotificationService::DELETED();
            return response()->json(['status' => 'success', 'message' => __('Delete successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }

    }

}
