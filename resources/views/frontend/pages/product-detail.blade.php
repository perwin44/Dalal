@extends('frontend.layouts.master')
@push('meta')
@php
    $url = urlencode(url()->current());
    $title = urlencode($product?->name);
    $description = urlencode($product?->description);
    $image = urlencode(asset($product?->image));
@endphp
@endpush

@section('content')

<!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="{{ url('/') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Shop</a>
                    <span class="breadcrumb-item active">Shop Detail</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Detail Start -->
    <div class="container-fluid pb-5">
        
        <div class="row px-xl-5">
            <div class="col-lg-5 mb-30">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner bg-light">
                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="{{asset($product?->image)}}" loading="lazy" alt="Image" style="height: 500px !important">
                        </div>
                        @foreach ($product->productImageGalleries as $productImage)
                        <div class="carousel-item">
                            <img class="w-100 h-100" src="{{asset($productImage?->image)}}" loading="lazy" alt="Image" style="height: 500px !important">
                        </div>
                        @endforeach
                        {{-- <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-3.jpg" alt="Image">
                        </div>
                        <div class="carousel-item">
                            <img class="w-100 h-100" src="img/product-4.jpg" alt="Image">
                        </div> --}}
                    </div>
                    <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                        <i class="fa fa-2x fa-angle-left text-dark"></i>
                    </a>
                    <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                        <i class="fa fa-2x fa-angle-right text-dark"></i>
                    </a>
                </div>
            </div>

            
            <div class="col-lg-7 h-auto mb-30">
                <div class="h-100 bg-light p-30">
                    <h3>{{$product->name}}</h3>
                    @if ($product->qty > 0)
                    <p class="wsus__stock_area"><span class="in_stock">in stock</span> ({{$product->qty}} item)</p>
                    @elseif ($product->qty === 0)
                    <p class="wsus__stock_area"><span class="out_stock">stock out</span> ({{$product->qty}} item)</p>
                    @endif
                    <div class="d-flex mb-3">
                        <div class="text-primary mr-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= count($product->reviews))

                            <small class="fa fa-star text-primary mr-1"></small>

                                @else
                                    <small class="far fa-star text-primary mr-1"></small>
                                @endif
                                    @endfor
                        </div>
                        <small class="pt-1">({{ count($product->reviews) }}) Reviews</small>
                    </div>
                    
                    <form class="shopping-cart-form">
                        @csrf
                    @if(checkDiscount($product))
                    <h5 class="font-weight-semi-bold mb-4">${{$product->offer_price}}</h5><h6 class="font-weight-semi-bold mb-4"><del>${{$product->price}}</del></h6>
                    @else
                    <h5  class="font-weight-semi-bold mb-4">${{$product->price}} </h5>
                    @endif
                    <p class="mb-4">{{$product->title}}</p>
                    <div class="d-flex mb-3">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    @foreach ($product->variants as $variant)
                        @if ($variant->status != 0)
                            <strong class="text-dark mr-3">{{ $variant->name }}:</strong>
                            
                            @foreach ($variant->productVariantItems as $variantItem)
                                @if ($variantItem->status != 0)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input type="radio"
                                            class="custom-control-input"
                                            id="variant-item-{{ $variantItem->id }}"
                                            name="variants[{{ $variant->id }}]" 
                                            value="{{ $variantItem->id }}"
                                            {{ $variantItem->is_default == 1 ? 'checked' : '' }}>
                                        <label class="custom-control-label"
                                            for="variant-item-{{ $variantItem->id }}">
                                            {{ $variantItem->name }}
                                        </label>
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </div>
                    
                    
                    
                <div class="d-flex flex-column">
                    <!-- Quantity and Add to Cart Row -->
                    <div class="d-flex align-items-center mb-3">
                        <input type="hidden" name="qty" value="1">
                        <div class="input-group quantity mr-3" style="width: 130px;">
                            <div class="input-group-btn">
                                <button type="button" class="btn btn-primary btn-minus">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>
                            <input type="text" name="qty" class="form-control bg-secondary border-0 text-center" value="1">
                            <div class="input-group-btn">
                                <button type="button" class="btn btn-primary btn-plus">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary px-3">
                            <i class="fa fa-shopping-cart mr-1"></i> Add To Cart
                        </button>
                    </div>
                    </form>

            <!-- Share on Section - moved below and aligned left -->
            <div class="d-flex  pt-2">
                <strong class="text-dark mr-2">Share on:</strong>
                <div class="d-inline-flex">
                    <ul class="d-inline-flex list-unstyled">
                        <li class="ez-facebook mr-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank" rel="noopener">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        </li>
                        <li class="ez-linkedin mr-2">
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $url }}&title={{ $title }}&summary={{ $description }}" target="_blank" rel="noopener">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </li>
                        <li class="ez-x">
                            <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}" target="_blank" rel="noopener">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
                </div>
            </div>
            
        </div>
        <div class="row px-xl-5">
            <div class="col">
                <div class="bg-light p-30">
                    <div class="nav nav-tabs mb-4">
                        <a class="nav-item nav-link text-dark active" data-toggle="tab" href="#tab-pane-1">Description</a>
                        <a class="nav-item nav-link text-dark" data-toggle="tab" href="#tab-pane-2">Information</a>
                        <a class="nav-item nav-link text-dark" data-toggle="tab" href="#tab-pane-3">Reviews ({{count($reviews)}})</a>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="tab-pane-1">
                            <h4 class="mb-3">Product Description</h4>
                            <p>{!! $product->description !!}</p>
                        </div>
                        <div class="tab-pane fade" id="tab-pane-2">
                            <h4 class="mb-3">Additional Information</h4>
                            <p>{!! $product->information !!}</p>
                            {{-- <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item px-0">
                                            Sit erat duo lorem duo ea consetetur, et eirmod takimata.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Amet kasd gubergren sit sanctus et lorem eos sadipscing at.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Duo amet accusam eirmod nonumy stet et et stet eirmod.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Takimata ea clita labore amet ipsum erat justo voluptua. Nonumy.
                                        </li>
                                      </ul> 
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item px-0">
                                            Sit erat duo lorem duo ea consetetur, et eirmod takimata.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Amet kasd gubergren sit sanctus et lorem eos sadipscing at.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Duo amet accusam eirmod nonumy stet et et stet eirmod.
                                        </li>
                                        <li class="list-group-item px-0">
                                            Takimata ea clita labore amet ipsum erat justo voluptua. Nonumy.
                                        </li>
                                      </ul> 
                                </div>
                            </div> --}}
                        </div>
                        <div class="tab-pane fade" id="tab-pane-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-4">{{count($reviews)}} review for "{{$product->name}}"</h4>
                                    @foreach ($reviews as $review)
                                    <div class="media mb-4">
                                        <img src="{{asset($review->user->avatar)}}" loading="lazy" alt="Image" class=" mr-3 mt-1">
                                        <div class="media-body">
                                            <h6>{{$review->user->name}}<small> - <i>{{date('d M Y', strtotime($review->created_at))}}</i></small></h6>
                                            <div class="text-primary mb-2">
                                                {{-- <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half-alt"></i>
                                                <i class="far fa-star"></i> --}}
                                                @for($i = 1; $i <= $review->rating; $i++)
                                                    <i class="fa fa-star text-warning"></i>
                                                @endfor
                                            </div>
                                            <p>{{$review->review}}</p>
                                        </div>
                                    </div>
                                    @endforeach

                                <div class="mt-5">
                                    @if ($reviews->hasPages())
                                        {{$reviews->links()}}
                                    @endif
                                </div>
                                </div>
                                
                                <div class="col-md-6">

                                    @php
                                        $isBrought = false;
                                        $orders = \App\Models\Order::where(['user_id' => auth()->user()?->id, 'order_status' => 'delivered'])->get();
                                        foreach ($orders as $key => $order) {
                                        $existItem = $order->orderProducts()->where('product_id', $product->id)->first();

                                        if($existItem){
                                            $isBrought = true;
                                        }
                                        }

                                    @endphp

                                    @if ($isBrought === true)
                                    <h4 class="mb-4">Leave a review</h4>
                                    <small>Your email address will not be published. Required fields are marked *</small>
                                    <form action="{{route('review.create')}}" method="POST">
                                        @csrf
                                    <div class="d-flex my-3">
                                        <p class="rating" class="mb-0 mr-2">Your Rating * :</p>
                                        <div name="rating" class="text-primary rating-stars">
                                            <i class="far fa-star" data-value="1"></i>
                                            <i class="far fa-star" data-value="2"></i>
                                            <i class="far fa-star" data-value="3"></i>
                                            <i class="far fa-star" data-value="4"></i>
                                            <i class="far fa-star" data-value="5"></i>
                                        </div>
                                    </div>

                                    <input type="hidden" name="rating" id="rating" value="0">

                                    
                                        <div class="form-group">
                                            <label for="message">Your Review *</label>
                                            <textarea id="message" name="review" cols="30" rows="5" class="form-control"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="name">Your Name *</label>
                                            <input type="text" name="name" class="form-control" id="name">
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Your Email *</label>
                                            <input type="email" name="email" class="form-control" id="email">
                                        </div>
                                        <input type="hidden" name="product_id" id="" value="{{$product->id}}">
                                        <div class="form-group mb-0">
                                            <input type="submit" value="Leave Your Review" class="btn btn-primary px-3">
                                        </div>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Detail End -->


    <!-- Products Start -->
    <div class="container-fluid py-5">
        <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">You May Also Like</span></h2>
        <div class="row px-xl-5">
            <div class="col">
                <div class="owl-carousel related-carousel">
                    @foreach ($latestproducts as $latestproduct)
                    
                    <div class="product-item bg-light">
                        <div class="product-img position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="{{asset($latestproduct->image)}}" loading="lazy" alt="">
                            <div class="product-action">
                                {{-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-shopping-cart"></i></a> --}}
                                <a class="btn btn-outline-dark btn-square btn-wishlist" href="" data-id="{{ $latestproduct->id }}"><i class="far fa-heart"></i></a>
                                {{-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a> --}}
                                {{-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-search"></i></a> --}}
                            </div>
                        </div>
                        <div class="text-center py-4">
                            <a class="h6 text-decoration-none text-truncate" href="{{route('product-detail', $latestproduct->slug)}}">{{$latestproduct->name}}</a>
                            <div class="d-flex align-items-center justify-content-center mt-2">
                                @if(checkDiscount($latestproduct))
                                    <h5>${{$latestproduct->offer_price}}</h5><h6 class="text-muted ml-2"><del>${{$latestproduct->price}}</del></h6>
                                    @else
                                    <h5>${{$latestproduct->price}}</h5>
                                @endif
                            </div>
                            <div class="d-flex align-items-center justify-content-center mb-1">
                                {{-- <small class="fa fa-star text-primary mr-1"></small>
                                <small class="fa fa-star text-primary mr-1"></small>
                                <small class="fa fa-star text-primary mr-1"></small>
                                <small class="fa fa-star text-primary mr-1"></small>
                                <small class="fa fa-star text-primary mr-1"></small> --}}
                                @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $latestproduct->reviews_avg_rating)
                                <small class="fa fa-star {{$i <= $latestproduct->reviews_avg_rating ? 'text-primary' : ' text-white'}}"></small>
                                @else
                                    <small class="far fa-star text-primary mr-1"></small>
                                @endif
                                @endfor
                                <small>({{ $latestproduct->reviews_count }})</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- Products End -->
@endsection

@push('scripts')

<script>
document.querySelectorAll('.rating-stars i').forEach(star => {
    star.addEventListener('click', function() {
        let value = this.getAttribute('data-value');
        document.getElementById('rating').value = value;

        // Fill stars up to clicked one
        document.querySelectorAll('.rating-stars i').forEach(s => {
            if (s.getAttribute('data-value') <= value) {
                s.classList.remove('far'); // empty
                s.classList.add('fas');    // filled
            } else {
                s.classList.remove('fas');
                s.classList.add('far');
            }
        });
    });
});
</script>

@endpush