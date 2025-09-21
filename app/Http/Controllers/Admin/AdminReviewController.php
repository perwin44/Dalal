<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index()
    {
        $reviews = ProductReview::latest()->paginate(25);
        return view('admin.product.review.index', compact('reviews'));
    }

    public function changeStatus(Request $request)
{
        $review = ProductReview::findOrFail($request->id);
        $review->status = $request->status == 'true' ? 1 : 0;
        $review->save();

        // NotificationService::STATUS();

        // return redirect()->back();
return response()->json([
        'message' => 'Status has been updated!',
        'status' => 'success',
    ]);
        // return response(['message' =>'Status has been updated!','status' => 'success']);
}
}
