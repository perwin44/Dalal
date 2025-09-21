<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\ProductImageGallery;
use App\Models\ProductVariant;
use App\Services\NotificationService;
use App\Traits\FileUpload;
use Illuminate\Http\Request;
use Str;

class ProductController extends Controller
{
    use FileUpload;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::where('status',1)->paginate(25);
        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
  public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'price' => ['required'],
            'qty' => ['required'],
            'description' => ['required'],
            'information' => ['required'],
            'status' => ['required']
        ]);
        

        $product = new Product();
        $product->image = $request->image ? $this->saveImage($request->file('image'), 'uploads') : null;
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->category_id = $request->category;
        $product->qty = $request->qty;
        $product->description = strip_tags($request->description);
        $product->information = $request->information;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price;
        $product->title = $request->title;
        $product->featured = $request->featured;
        $product->arrived = $request->arrived;
        $product->status = $request->status;
        $product->is_approved = 1;
        $product->save();

        NotificationService::CREATED();


        return redirect()->route('admin.products.index');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image' => ['nullable', 'image', 'max:3000'],
            'name' => ['required', 'max:200'],
            'category' => ['required'],
            'price' => ['required'],
            'qty' => ['required'],
            'description' => ['required'],
            'information' => ['required'],
            'status' => ['required']
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
        $product->image = $this->saveImage($request->file('image'), 'uploads');
    }
        //remove the old image
        if($request->file('image') && $request->image && file_exists($request->file('image'))){
            unlink($request->file('image'));
        }
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->category_id = $request->category;
        $product->qty = $request->qty;
        $product->description = strip_tags($request->description);
        $product->information = $request->information;
        $product->price = $request->price;
        $product->offer_price = $request->offer_price;
        $product->title = $request->title;
        $product->featured = $request->featured;
        $product->arrived = $request->arrived;
        $product->status = $request->status;
        $product->is_approved = 1;
        $product->save();

        NotificationService::UPDATED();

        return redirect()->route('admin.products.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        if(OrderProduct::where('product_id',$product->id)->count() > 0){
            //return response(['status' => 'error', 'message' => 'This product have orders can\'t delete it.']);
            return response()->json(['status' => 'error', 'message' => 'This product has orders and can\'t  be deleted.'], 400);
            //NotificationService::ERROR2();
        }

        /** Delte the main product image */
        $this->deleteFile($product->image);

        /** Delete product gallery images */
        $galleryImages = ProductImageGallery::where('product_id', $product->id)->get();
        foreach($galleryImages as $image){
            $this->deleteFile($image->image);
            $image->delete();
        }

        // /** Delete product variants if exist */
        $variants = ProductVariant::where('product_id', $product->id)->get();

        foreach($variants as $variant){
            $variant->productVariantItems()->delete();
            $variant->delete();
        }
        try {
            $product->delete();
            $this->deleteFile($product->image);
            NotificationService::DELETED();
            return response()->json(['status' => 'success', 'message' => __('Delete successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

}
