<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Notifications\NotificationServiceProvider;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = ProductReview::where('user_id', user()->id)->latest()->paginate(25);
        return view('frontend.dashboard.review.index', compact('reviews'));
    }
     public function create(Request $request)
    {

        $request->validate([
            'rating' => ['required'],
            'review' => ['required', 'max:200'],
            
        ]);

        $checkReviewExist = ProductReview::where(['product_id' => $request->product_id, 'user_id' => Auth::user()->id])->first();
        if($checkReviewExist){
            NotificationService::ERROR1();
            return redirect()->back();
        }

        

        $productReview = new ProductReview();
        $productReview->product_id = $request->product_id;
        $productReview->user_id = Auth::user()->id;
        $productReview->rating = $request->rating;
        $productReview->review = $request->review;
        $productReview->name = $request->name;
        $productReview->email = $request->email;
        $productReview->status = 0;

        $productReview->save();


        NotificationService::REVIEW();

        return redirect()->back();

    }
}
