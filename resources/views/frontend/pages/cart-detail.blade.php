@php
  $categories=\App\Models\Category::all();
@endphp

@extends('frontend.layouts.master')


@section('content')

<!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="{{ url('/') }}">Home</a>
                    <a class="breadcrumb-item text-dark" href="{{route('products.indexfront')}}">Shop</a>
                    <span class="breadcrumb-item active">Shopping Cart</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Cart Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-light table-borderless table-hover text-center mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Products</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Remove</th>
                        </tr>
                    </thead>
                    @foreach ($cartItems as $item)
                    <tbody class="align-middle">
                        <tr>
                            <td class="align-middle">
                                <img src="{{asset($item->options->image)}}" loading="lazy" alt="" style="width: 50px;"> 
                                <div class="wsus__pro_name">
                                    <p>{!! $item->name !!}</p>

                                    @if(isset($item->options->variants) && is_array($item->options->variants) && count($item->options->variants) > 0)
                                    @foreach ($item->options->variants as $key => $variant)
                                        <span>{{$key}}: {{$variant['name']}} ({{'$'.$variant['price']}})</span>
                                    @endforeach
                                
                                @endif
                                
                                </div>
                            </td>
                            <td class="align-middle">
                            @if(checkDiscount($item))
                            <h5>${{$item->offer_price}}</h5><h6 class="text-muted ml-2"><del>${{$item->price}}</del></h6>
                            @else
                            <h5>${{$item->price}}</h5>
                            @endif
                        </td>
                            <td class="align-middle">
                                <div class="input-group quantity mx-auto" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-primary btn-minus product-decrement" data-rowid="{{$item->rowId}}">
                                        <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control form-control-sm bg-secondary border-0 text-center product-qty" data-rowid="{{$item->rowId}}" min="1" max="100" value="{{$item->qty}}" readonly >
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-primary btn-plus product-increment" data-rowid="{{$item->rowId}}">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle" id="product-total-{{$item->rowId}}">
                               ${{ (floatval($item->price) + floatval($item->options->variants_total)) * floatval($item->qty) }}
                            </td>
                            <td class="align-middle"><a href="{{route('cart.remove-product', $item->rowId)}}" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></a></td>
                        </tr>
                    </tbody>
                    @endforeach
                </table>

                @if (count($cartItems) === 0)
                    <div class="text-center py-5">
                        <h4>Your cart is empty!</h4>
                        <p>Add some products to your cart to continue shopping.</p>
                        <a href="{{ route('products.indexfront') }}" class="btn btn-primary">Continue Shopping</a>
                    </div>
                @endif

            </div>
            <div class="col-lg-4">
                <form class="mb-30" action="">
                    <div class="input-group">
                         <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Shipping Methods</span></h5>
                        <div class="bg-light p-30 mb-5 ">
                         @foreach ($shippingMethods as $method)
                                @if ($method->type === 'min_cost' && getCartTotal() >= $method->min_cost)
                                    <div class="form-check">
                                        <input class="form-check-input shipping_method" type="radio" name="shipping_method" id="shipping_method_{{$method->id}}"
                                            value="{{$method->id}}" data-id="{{$method->cost}}">
                                        <label class="form-check-label" for="shipping_method_{{$method->id}}">
                                            {{$method->name}}
                                            <span>cost: ({{'$'}}{{$method->cost}})</span>
                                        </label>
                                    </div>
                                @elseif ($method->type === 'flat_cost')
                                    <div class="form-check">
                                        <input class="form-check-input shipping_method" type="radio" name="shipping_method" id="shipping_method_{{$method->id}}"
                                            value="{{$method->id}}" data-id="{{$method->cost}}">
                                        <label class="form-check-label" for="shipping_method_{{$method->id}}">
                                            {{$method->name}}
                                            <span>cost: ({{'$'}}{{$method->cost}})</span>
                                        </label>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </form>
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Cart Summary</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h6>Subtotal</h6>
                            <h6 id="cart-subtotal">${{getCartTotal()}}</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                             <h6 class="font-weight-medium" >Shipping</h6>
                            <h6 class="font-weight-medium" id="shipping_fee">$0</h6>
                             
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5 id="cart-total" data-id="{{getMainCartTotal()}}">${{getMainCartTotal()}}</h5>
                        </div>

                            <form action="" id="checkOutForm">
                                <input type="hidden" name="shipping_method_id" value="" id="shipping_method_id">
                            </form>

                        <a href="{{route('checkout')}}" class="btn btn-block btn-primary font-weight-bold my-3 py-3" id="submitCheckoutForm">Proceed To Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart End -->


@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // increment product quantity
$('.product-increment').on('click', function(){
    let rowId = $(this).data('rowid');
    let input = $(this).closest('.input-group').find('.product-qty');
    let quantity = parseInt(input.val()) ;
    
    // Debug logging
    console.log('Sending increment request:', { rowId: rowId, quantity: quantity });

    $.ajax({
        url: "{{route('cart.update-quantity')}}",
        method: 'POST',
        data: {
            rowId: rowId,
            quantity: quantity
        },
        success: function(data){
            if(data.status === 'success'){
                input.val(quantity);
                $('#product-total-' + rowId).text('$' + data.product_total);
                renderCartSubTotal();
                notyf.success(`${data.message}`);
            }else if (data.status === 'error'){
                notyf.error(`${data.message}`);
                // Reload to get correct values
                location.reload();
            }
        },
        error: function(xhr, status, error){
            console.error('AJAX Error:', error);
            console.error('Response:', xhr.responseText);
            notyf.error('An error occurred while updating quantity');
            location.reload();
        }
    });
})

// decrement product quantity
$('.product-decrement').on('click', function(){
    let rowId = $(this).data('rowid');
    let input = $(this).closest('.input-group').find('.product-qty');
    let quantity = parseInt(input.val()) ;

    if(quantity < 1){
        quantity = 1;
        return;
    }

    // Debug logging
    console.log('Sending decrement request:', { rowId: rowId, quantity: quantity });

    $.ajax({
        url: "{{route('cart.update-quantity')}}",
        method: 'POST',
        data: {
            rowId: rowId,
            quantity: quantity
        },
        success: function(data){
            if(data.status === 'success'){
                input.val(quantity);
                $('#product-total-' + rowId).text('$' + data.product_total);
                renderCartSubTotal();
                notyf.success(`${data.message}`);
            }else if (data.status === 'error'){
                notyf.error(`${data.message}`);
                location.reload();
            }
        },
        error: function(xhr, status, error){
            console.error('AJAX Error:', error);
            console.error('Response:', xhr.responseText);
            notyf.error('An error occurred while updating quantity');
            location.reload();
        }
    });
})


        // get subtotal of cart and put it on dom
        function renderCartSubTotal(){
            // Refresh the page to show updated cart totals
            window.location.reload();
        }

        $('input[type="radio"]').prop('checked', false);
        $('#shipping_method_id').val("");
        $('#shipping_address_id').val("");

        $('.shipping_method').on('click', function(){
            // Reset any previous shipping calculations first
            let originalTotal = parseFloat($('#cart-total').data('id'));
            
            let shippingFee = parseFloat($(this).data('id'));
            let currentTotalAmount = originalTotal; // Use original total, not current displayed total
            
            // Validate the values
            if (isNaN(shippingFee) || isNaN(currentTotalAmount)) {
                console.error('Invalid shipping fee or total amount:', { shippingFee, currentTotalAmount });
                notyf.error('Error calculating shipping. Please refresh the page.');
                return;
            }
            
            // Debug logging
            console.log('Shipping method selected:', {
                shippingFee: shippingFee,
                currentTotalAmount: currentTotalAmount,
                originalTotal: originalTotal
            });
            
            let totalAmount = currentTotalAmount + shippingFee;

            $('#shipping_method_id').val($(this).val());
            $('#shipping_fee').text("$" + shippingFee.toFixed(2));
            $('#cart-total').text("$" + totalAmount.toFixed(2));
            
            console.log('Updated total:', totalAmount);
        })

        $('.shipping_address').on('click', function(){
            $('#shipping_address_id').val($(this).data('id'));
        })

        // Function to reset shipping calculations
        function resetShippingCalculation() {
            $('#shipping_fee').text("$0");
            let originalTotal = parseFloat($('#cart-total').data('id'));
            $('#cart-total').text("$" + originalTotal.toFixed(2));
            $('#shipping_method_id').val("");
            // Uncheck all shipping method radio buttons
            $('input[name="shipping_method"]').prop('checked', false);
        }

        // Reset shipping when page loads
        resetShippingCalculation();
        
        // Test function to debug shipping calculations
        function testShippingCalculation() {
            console.log('=== Shipping Calculation Test ===');
            console.log('Cart total element:', $('#cart-total'));
            console.log('Cart total data-id:', $('#cart-total').data('id'));
            console.log('Cart total text:', $('#cart-total').text());
            console.log('Shipping fee element:', $('#shipping_fee'));
            console.log('Shipping method ID element:', $('#shipping_method_id'));
            console.log('Available shipping methods:', $('.shipping_method').length);
            $('.shipping_method').each(function(index) {
                console.log(`Method ${index + 1}:`, {
                    value: $(this).val(),
                    cost: $(this).data('id'),
                    checked: $(this).is(':checked')
                });
            });
        }
        
        // Call test function on page load
        testShippingCalculation();

        // submit checkout form
$('#submitCheckoutForm').on('click', function(e){
    e.preventDefault();

    if($('#shipping_method_id').val() == ""){
        notyf.error('Shipping method is required');
    } else {
        $.ajax({
            url: "{{ route('checkout.form-submit') }}",
            method: 'POST',
            data: $('#checkOutForm').serialize(),
            beforeSend: function(){
                $('#submitCheckoutForm').html('<i class="fa fa-spinner fa-spin fa-1x"></i>');
            },
            success: function(data){
                if(data.status === 'success'){
                    $('#submitCheckoutForm').text('Place Order');
                    // redirect user to next page
                    window.location.href = data.redirect_url;
                }
            },
            error: function(xhr){
                if(xhr.status === 401){
                    // redirect to signup/login page
                    window.location.href = "{{ route('login') }}"; 
                    // or use: "{{ route('login') }}" depending on your flow
                } else {
                    console.log(xhr.responseText);
                }
            }
        });
    }
});



    })
</script>
@endpush