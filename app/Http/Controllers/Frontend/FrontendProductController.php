<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class FrontendProductController extends Controller
{
    public function productsIndex(Request $request)
    {

        $productsQuery = Product::withAvg('reviews', 'rating')
            ->withCount('reviews')->with(['variants', 'category', 'productImageGalleries'])
            ->where(['status' => 1, 'is_approved' => 1]);

        if ($request->has('category')) {
            $category = Category::where('slug', $request->category)->firstOrFail();
            $productsQuery->where('category_id', $category->id);
        }

        if ($request->has('search')) {
            $productsQuery->where(function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%')
                    ->orWhereHas('category', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->search . '%')
                            ->orWhere('description', 'like', '%' . $request->search . '%');
                    });
            });
        }

        // Apply price filter if provided
        if ($request->has('price_range')) {
            $priceRange = $request->price_range;
            if ($priceRange !== 'all' && $priceRange !== null) {
                $ranges = explode('-', $priceRange);
                if (count($ranges) === 2) {
                    $minPrice = (float) $ranges[0];
                    $maxPrice = (float) $ranges[1];
                    $productsQuery->where(function ($query) use ($minPrice, $maxPrice) {
                        $query->whereBetween('price', [$minPrice, $maxPrice])
                            ->orWhereBetween('offer_price', [$minPrice, $maxPrice]);
                    });
                }
            }
        }

        // Generate dynamic price filters
        $priceFilters = $this->generatePriceFilters($productsQuery);

        $productsQuery->orderBy('id', 'DESC');
        $products = $productsQuery->paginate(6);
        $categories = Category::where(['status' => 1])->get();
        return view('frontend.pages.product', compact('categories', 'products', 'priceFilters'));
    }

    private function generatePriceFilters($productsQuery)
    {
        // Get all products for price range calculation
        $allProducts = Product::where(['status' => 1, 'is_approved' => 1])->get();

        if ($allProducts->isEmpty()) {
            return [
                ['id' => 'price-all', 'label' => 'All Prices', 'count' => 0, 'checked' => true]
            ];
        }

        // Calculate min and max prices
        $minPrice = $allProducts->min('price');
        $maxPrice = $allProducts->max('price');

        // If there are offer prices, consider them too
        $minOfferPrice = $allProducts->where('offer_price', '>', 0)->min('offer_price');
        $maxOfferPrice = $allProducts->where('offer_price', '>', 0)->max('offer_price');

        $actualMinPrice = min($minPrice, $minOfferPrice ?? $minPrice);
        $actualMaxPrice = max($maxPrice, $maxOfferPrice ?? $maxPrice);

        // Create price ranges
        $priceRanges = [];
        $rangeSize = ceil(($actualMaxPrice - $actualMinPrice) / 5); // 5 ranges

        if ($rangeSize <= 0) {
            $rangeSize = 1;
        }

        // Add "All Prices" option
        $priceRanges[] = [
            'id' => 'price-all',
            'label' => 'All Prices',
            'count' => $allProducts->count(),
            'checked' => true
        ];

        // Generate price ranges
        for ($i = 0; $i < 5; $i++) {
            $rangeStart = $actualMinPrice + ($i * $rangeSize);
            $rangeEnd = $actualMinPrice + (($i + 1) * $rangeSize);

            // Count products in this range
            $count = $allProducts->filter(function ($product) use ($rangeStart, $rangeEnd) {
                $productPrice = $product->offer_price > 0 ? $product->offer_price : $product->price;
                return $productPrice >= $rangeStart && $productPrice <= $rangeEnd;
            })->count();

            if ($count > 0) {
                $priceRanges[] = [
                    'id' => 'price-' . ($i + 1),
                    'label' => '$' . number_format($rangeStart, 0) . ' - $' . number_format($rangeEnd, 0),
                    'count' => $count,
                    'checked' => false,
                    'range' => $rangeStart . '-' . $rangeEnd
                ];
            }
        }

        return $priceRanges;
    }

    /** Show product detail page */
    public function showProduct(string $slug)
    {


        $categories = Category::where(['status' => 1])->get();
        $product = Product::with(['variants', 'category', 'productImageGalleries'])->where('slug', $slug)->where('status', 1)->first();
        $reviews = ProductReview::where('product_id', $product->id)->where('status', 1)->paginate(10);

        $latestproducts = Product::withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->select('id', 'name', 'slug', 'image', 'price', 'offer_price', 'category_id', 'created_at')
            ->where('status', 1)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->latest()
            ->take(10)
            ->distinct()
            ->get();

        if ($latestproducts->isEmpty()) {
            $latestproducts = Product::withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->select('id', 'name', 'slug', 'image', 'price', 'offer_price', 'category_id', 'created_at')
                ->where('status', 1)
                ->where('id', '!=', $product->id)
                ->latest()
                ->take(10)
                ->distinct()
                ->get();
        }

        return view('frontend.pages.product-detail', compact('product', 'categories', 'reviews', 'latestproducts'));
    }
}
