<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImageGallery;
use App\Services\NotificationService;
use App\Traits\FileUpload;
use Illuminate\Http\Request;

class ProductImageGalleryController extends Controller
{
    use FileUpload;
    /**
     * Display a listing of the resource.
     */
    public function index($product)
    {
    $product = Product::findOrFail($product);
    $images=ProductImageGallery::where('product_id', $product->id)->paginate(3);
    return view('admin.product.image-gallery.index', compact('product','images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'image.*' => ['required', 'image', 'max:2048']
        ]);

        /** Handle image upload */
        $imagePaths = $this->uploadMultiImage($request, 'image', 'uploads');
        if (is_array($imagePaths)) {
            foreach($imagePaths as $path){
                $productImageGallery = new ProductImageGallery();
                $productImageGallery->image = $path;
                $productImageGallery->product_id = $request->product;
                $productImageGallery->save();
            }
} else {
    abort('404');
}
        NotificationService::CREATED();

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($product, $image_gallery)
    {
        // $productImage = ProductImageGallery::findOrFail($id);
    
    try {
         $productImage = ProductImageGallery::where('product_id', $product)
                         ->where('id', $image_gallery)
                         ->firstOrFail();
        $this->deleteFile($productImage->image);
        $productImage->delete();
        NotificationService::DELETED();
        return response()->json(['status' => 'success', 'message' => __('Delete successfully')], 200);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }

}
}