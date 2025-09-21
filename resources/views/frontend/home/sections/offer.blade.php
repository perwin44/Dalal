<div class="container-fluid pt-5 pb-3">
        <div class="row px-xl-5">
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 300px;">
                    <img class="img-fluid" src="{{ asset($cardSection?->background_image_one) }}" loading="lazy" alt="">
                    <div class="offer-text">
                        <h6 class="text-white text-uppercase">{{ $cardSection?->card_title_one }}</h6>
                        <h3 class="text-white mb-3">{{ $cardSection?->button_text_one }}</h3>
                        <a href="{{ $cardSection?->button_url_one }}" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-offer mb-30" style="height: 300px;">
                    <img class="img-fluid" src="{{ asset($cardSection?->background_image_two) }}" loading="lazy" alt="">
                    <div class="offer-text">
                        <h6 class="text-white text-uppercase">{{ $cardSection?->card_title_two }}</h6>
                        <h3 class="text-white mb-3">{{ $cardSection?->button_text_two }}</h3>
                        <a href="{{ $cardSection?->button_url_two }}" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>