@extends('frontend.layouts.master')


@section('content')


    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="{{ url('/') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="{{route('products.indexfront')}}">Shop</a>
                    <span class="breadcrumb-item active">Shop List</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <!-- Shop Sidebar Start -->
            <div class="col-lg-3 col-md-4">
                <!-- Price Start -->
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by price</span></h5>
                <div class="bg-light p-4 mb-30" id="price-filter">
                    <form id="price-filter-form">
                        @foreach($priceFilters as $filter)
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input price-checkbox" 
                                   id="{{ $filter['id'] }}" 
                                   data-range="{{ $filter['range'] ?? 'all' }}"
                                   {{ $filter['checked'] ? 'checked' : '' }}>
                            <label class="custom-control-label" for="{{ $filter['id'] }}">{{ $filter['label'] }}</label>
                            <span class="badge border font-weight-normal">{{ $filter['count'] }}</span>
                        </div>
                        @endforeach
                    </form>
                    
                    <!-- Clear Filters Button -->
                    @if(request()->has('price_range') || request()->has('category') || request()->has('search'))
                    <div class="mt-3">
                        <a href="{{ route('products.indexfront') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa fa-times mr-1"></i> Clear All Filters
                        </a>
                    </div>
                    @endif
                </div>
                <!-- Price End -->
                
                <!-- Category Start -->
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by Category</span></h5>
                <div class="bg-light p-4 mb-30">
                    <form>
                        
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" checked id="">
                            <label class="" style="color: black !important" for="price-all"><a href="{{route('products.indexfront')}}">All Categories:</a></label>
                            {{-- <span class="badge border font-weight-normal">{{ $category->products->count() ?? 0 }}</span> --}}
                        </div>
                        @foreach ($categories as $category)
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" id="color-1">
                            <label class="" style="color: black !important;text-decoration:none" for=""><a href="{{route('products.indexfront',['category' => $category->slug] )}}">{{$category->name}}</a></label>
                            <span class="badge border font-weight-normal">{{ $category->products->count() ?? 0 }}</span>
                        </div>
                        @endforeach
                    </form>
                </div>
                <!-- Category End -->

                <!-- Size Start -->
                {{-- <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by size</span></h5>
                <div class="bg-light p-4 mb-30">
                    <form>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" checked id="size-all">
                            <label class="custom-control-label" for="size-all">All Size</label>
                            <span class="badge border font-weight-normal">1000</span>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" id="size-1">
                            <label class="custom-control-label" for="size-1">XS</label>
                            <span class="badge border font-weight-normal">150</span>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" id="size-2">
                            <label class="custom-control-label" for="size-2">S</label>
                            <span class="badge border font-weight-normal">295</span>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" id="size-3">
                            <label class="custom-control-label" for="size-3">M</label>
                            <span class="badge border font-weight-normal">246</span>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
                            <input type="checkbox" class="custom-control-input" id="size-4">
                            <label class="custom-control-label" for="size-4">L</label>
                            <span class="badge border font-weight-normal">145</span>
                        </div>
                        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
                            <input type="checkbox" class="custom-control-input" id="size-5">
                            <label class="custom-control-label" for="size-5">XL</label>
                            <span class="badge border font-weight-normal">168</span>
                        </div>
                    </form>
                </div> --}}
                <!-- Size End -->
            </div>
            <!-- Shop Sidebar End -->


            <!-- Shop Product Start -->
            <div class="col-lg-9 col-md-8">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                {{-- <button class="btn btn-sm btn-light"><i class="fa fa-th-large"></i></button> --}}
                                {{-- <button class="btn btn-sm btn-light ml-2"><i class="fa fa-bars"></i></button> --}}
                            </div>
                            <div class="ml-2">
                                {{-- <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">Sorting</button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="#">Latest</a>
                                        <a class="dropdown-item" href="#">Popularity</a>
                                        <a class="dropdown-item" href="#">Best Rating</a>
                                    </div>
                                </div> --}}
                                {{-- <div class="btn-group ml-2">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">Showing</button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="#">10</a>
                                        <a class="dropdown-item" href="#">20</a>
                                        <a class="dropdown-item" href="#">30</a>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    @foreach($products as $product)
                    <div class="col-lg-4 col-md-6 col-sm-6 pb-1">
                        <div class="product-item bg-light mb-4">
                            <div class="product-img position-relative overflow-hidden">
                                <img class="img-fluid w-100" src="{{asset($product->image)}}" loading="lazy" alt="">
                                <div class="product-action">
                                    {{-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-shopping-cart"></i></a> --}}
                                    <a class="btn btn-outline-dark btn-square btn-wishlist" data-id="{{ $product->id }}" href=""><i class="far fa-heart"></i></a>
                                    {{-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-sync-alt"></i></a> --}}
                                    {{-- <a class="btn btn-outline-dark btn-square" href=""><i class="fa fa-search"></i></a> --}}
                                </div>
                            </div>
                            <div class="text-center py-4">
                                <a class="h6 text-decoration-none text-truncate" href="{{route('product-detail', $product->slug)}}">{{$product->name}}</a>
                                <div class="d-flex align-items-center justify-content-center mt-2">
                                    @if(checkDiscount($product))
                                    <h5>${{$product->offer_price}}</h5><h6 class="text-muted ml-2"><del>${{$product->price}}</del></h6>
                                    @else
                                    <h5>${{$product->price}}</h5>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center justify-content-center mb-1">
                                    
                                @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $product->reviews_avg_rating)
                            <small class="fa fa-star {{$i <= $product->reviews_avg_rating ? 'text-primary' : ' text-white'}}"></small>
                            @else
                                    <small class="far fa-star text-primary mr-1"></small>
                                @endif
                                    @endfor
                                    <small>({{ $product->reviews->count() }})</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if ($products->hasPages())
                    <div class="col-12">
                        <nav>
                            {{ $products->links() }}
                          {{-- <ul class="pagination justify-content-center">
                            <li class="page-item disabled"><a class="page-link" href="#">Previous</span></a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                          </ul> --}}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
            <!-- Shop Product End -->
        </div>
    </div>
    <!-- Shop End -->


@endsection

@push('scripts')

<script>
$(document).ready(function() {
    // Handle price filter checkbox changes
    $('.price-checkbox').on('change', function() {
        const selectedRange = $(this).data('range');
        const currentUrl = new URL(window.location);
        
        // Remove existing price_range parameter
        currentUrl.searchParams.delete('price_range');
        
        // Add new price_range parameter if not "all"
        if (selectedRange !== 'all') {
            currentUrl.searchParams.set('price_range', selectedRange);
        }
        
        // Preserve other query parameters (category, search, page)
        // These will be automatically preserved by the URL object
        
        // Redirect to filtered results
        window.location.href = currentUrl.toString();
    });
    
    // Set the correct checkbox as checked based on current filter
    const urlParams = new URLSearchParams(window.location.search);
    const currentPriceRange = urlParams.get('price_range');
    
    if (currentPriceRange) {
        // Uncheck all checkboxes first
        $('.price-checkbox').prop('checked', false);
        
        // Check the appropriate checkbox
        $(`.price-checkbox[data-range="${currentPriceRange}"]`).prop('checked', true);
    } else {
        // If no price filter is applied, check "All Prices"
        $('#price-all').prop('checked', true);
    }
});
</script>

@endpush