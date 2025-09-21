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
                    <span class="breadcrumb-item active">Checkout</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Checkout Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Billing Address</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="row shipping_address" data-id="{{$user->id}}">
                        <div class="col-md-6 form-group">
                            <label>First Name</label>
                            <input class="form-control" type="text" placeholder="John" name="name" value="{{ $user->name }}" >
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Last Name</label>
                            <input class="form-control" type="text" placeholder="Doe" name="last_name" value="{{ $user->last_name }}" >
                        </div>
                        <div class="col-md-6 form-group">
                            <label>E-mail</label>
                            <input class="form-control" type="text" placeholder="example@email.com" name="email" value="{{ $user->email }}" >
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Mobile No</label>
                            <input class="form-control" type="text" placeholder="+123 456 789" name="mobile" value="{{ $user->mobile }}" >
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Address Line 1</label>
                            <input class="form-control" type="text" placeholder="123 Street" name="address1" value="{{ $user->address1 }}" >
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Address Line 2</label>
                            <input class="form-control" type="text" placeholder="123 Street" name="address2" value="{{ $user->address2 }}" >
                        </div>
                        <div class="col-md-6 form-group">
                        <x-frontend.input-select  name="country" :label="__('Country')" class="custom-select select_2">
                            @foreach (config('options.countries') as $kye => $value)
                                <option  @selected($user->country == $value) value="{{ $value }}">
                                    {{ $value }}</option>
                            @endforeach
                        </x-frontend.input-select>
                    </div>
                        <div class="col-md-6 form-group">
                            <label>City</label>
                            <input class="form-control" type="text" name="city" placeholder="New York" value="{{ $user->city }}" >
                        </div>

                        <form method="POST" id="checkOutForm">
                            @csrf
                            <input type="hidden" name="shipping_address_id" value="" id="shipping_address_id">
                            <input type="hidden" name="payment_method" value="" id="payment_method">
                        </form>

                        <div class="col-md-12 form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" name="address_confirmed" 
                                    class="custom-control-input address-confirmed shipping_address" 
                                    data-id="{{ $user->id }}" 
                                    id="addressConfirmed">
                                <label class="custom-control-label" for="addressConfirmed">
                                    I confirm this address is correct
                                </label>
                            </div>
                            <small class="text-danger" id="addressError" style="display: none;">Please confirm your address</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Order Total</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom">
                        <h6 class="mb-3">Products</h6>
                        @foreach (Cart::content() as $product)
                        <div class="d-flex justify-content-between">
                             <p>{{ $product->name }}</p>
                            @if(checkDiscount($product))
                                <h5>${{$product->offer_price}}</h5><h6 class="text-muted ml-2"><del>${{$product->price}}</del></h6>
                            @else
                                <h5>${{$product->price}}</h5>
                            @endif 
                        </div>
                        @endforeach
                    </div>
                    <div class="border-bottom pt-3 pb-2">
                        <div class="d-flex justify-content-between mb-3">
                            <h6>Subtotal</h6>
                            <h6>${{ Cart::subtotal() }}</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Shipping</h6>
                            <h6>${{ getShppingFee() }}</h6>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5>${{ getFinalPayableAmount() }}</h5>
                        </div>
                    </div>
                </div>
                <div class="mb-5">
                    <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Payment</span></h5>
                    <div class="bg-light p-30">
                        <div class="form-group">
                            <div class="custom-control custom-radio d-flex align-items-center">
                                <input type="radio" class="custom-control-input payment-method" name="payment" id="cod" value="cod">
                                <label class="custom-control-label mr-3" for="cod">Cash On Delivery</label>
                                <a href="{{route('cod.payment')}}" class="btn btn-primary btn-sm ml-auto cod-proceed-btn" style="display: none;">Proceed</a>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-radio d-flex align-items-center">
                                <input type="radio" class="custom-control-input payment-method" name="payment" id="omt" value="omt">
                                <label class="custom-control-label mr-3" for="omt">OMT</label>
                                <a href="{{route('omt.payment')}}" class="btn btn-primary btn-sm ml-auto omt-proceed-btn" style="display: none;">Proceed</a>
                            </div>
                        </div>
                        <small class="text-danger" id="paymentError" style="display: none;">Please select a payment method</small>
                        
                        {{-- <button class="btn btn-block btn-primary font-weight-bold py-3" id="submitCheckoutForm">Place Order</button> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Checkout End -->

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Set up CSRF token for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Debug: Log initial state
        console.log('Initial shipping_address_id:', $('#shipping_address_id').val());
        console.log('Initial checkbox state:', $('.address-confirmed').is(':checked'));

        // Handle address confirmation checkbox
        $('.address-confirmed').change(function() {
            if ($(this).is(':checked')) {
                $('#shipping_address_id').val($(this).data('id'));
                $('#addressError').hide();
                console.log('Address confirmed, shipping address ID set to:', $(this).data('id'));
            } else {
                $('#shipping_address_id').val("");
                console.log('Address confirmation removed, shipping address ID cleared');
            }
        });

        // Show/hide proceed buttons based on selection
        $('.payment-method').change(function() {
            $('#paymentError').hide();
            
            const selectedMethod = $(this).val();
            $('#payment_method').val(selectedMethod);
            console.log('Payment method selected:', selectedMethod);

            // Hide all proceed buttons first
            $('.cod-proceed-btn, .omt-proceed-btn').hide();

            // Show the appropriate button based on selection
            if (selectedMethod === 'cod') {
                $('.cod-proceed-btn').show();
                console.log('COD proceed button shown');
            } else if (selectedMethod === 'omt') {
                $('.omt-proceed-btn').show();
                console.log('OMT proceed button shown');
            }
        });

        // Handle COD proceed button click
        $('.cod-proceed-btn').on('click', function(e) {
            e.preventDefault();
            console.log('COD proceed button clicked');
            
            if (validateCheckoutForm()) {
                submitCheckoutForm('cod').then(function(response) {
                    if (response.status === 'success') {
                        // Redirect to COD payment page
                        window.location.href = "{{ route('cod.payment') }}";
                    }
                }).catch(function(error) {
                    console.error('Form submission failed:', error);
                    notyf.error('Failed to process order. Please try again.');
                });
            }
        });

        // Handle OMT proceed button click
        $('.omt-proceed-btn').on('click', function(e) {
            e.preventDefault();
            console.log('OMT proceed button clicked');
            
            if (validateCheckoutForm()) {
                submitCheckoutForm('omt').then(function(response) {
                    if (response.status === 'success') {
                        // Redirect to OMT payment page
                        window.location.href = "{{ route('omt.payment') }}";
                    }
                }).catch(function(error) {
                    console.error('Form submission failed:', error);
                    notyf.error('Failed to process order. Please try again.');
                });
            }
        });

        // Validation function
        function validateCheckoutForm() {
            let hasError = false;
            
            // Check if address is confirmed
            if (!$('.address-confirmed').is(':checked')) {
                $('#addressError').show();
                hasError = true;
                console.log('Validation failed: Address not confirmed');
            } else {
                $('#addressError').hide();
            }
            
            // Check if payment method is selected
            if (!$('.payment-method').is(':checked')) {
                $('#paymentError').show();
                hasError = true;
                console.log('Validation failed: Payment method not selected');
            } else {
                $('#paymentError').hide();
            }
            
            // Check if shipping address is selected
            if ($('#shipping_address_id').val() === "") {
                notyf.error('Please confirm your address');
                hasError = true;
                console.log('Validation failed: Shipping address ID is empty');
            }
            
            return !hasError;
        }

        // Function to submit checkout form via AJAX
        function submitCheckoutForm(paymentMethod = null) {
            return new Promise(function(resolve, reject) {
                // Collect all address data
                let addressData = {
                    name: $('input[name="name"]').val(),
                    last_name: $('input[name="last_name"]').val(),
                    email: $('input[name="email"]').val(),
                    mobile: $('input[name="mobile"]').val(),
                    address1: $('input[name="address1"]').val(),
                    address2: $('input[name="address2"]').val(),
                    country: $('select[name="country"]').val(),
                    city: $('input[name="city"]').val(),
                };

                // Get form data
                let formData = $('#checkOutForm').serializeArray();
                
                // Add address data to form data
                $.each(addressData, function(key, value) {
                    formData.push({name: key, value: value});
                });

                // If payment method is provided, add it
                if (paymentMethod) {
                    formData.push({name: 'payment_method', value: paymentMethod});
                }

                console.log('Submitting form data:', formData);

                $.ajax({
                    url: "{{ route('payment.form-submit') }}",
                    method: 'POST',
                    data: $.param(formData),
                    success: function(response) {
                        if (response.status === 'success') {
                            console.log('Form submitted successfully');
                            resolve(response);
                        } else {
                            console.error('Form submission failed:', response.message);
                            reject(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        console.error('Response:', xhr.responseText);
                        
                        // Handle validation errors
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            let errorMessage = 'Please fix the following errors:';
                            
                            for (const field in errors) {
                                errorMessage += '\n- ' + errors[field][0];
                            }
                            
                            notyf.error(errorMessage);
                            reject(errorMessage);
                        } else {
                            notyf.error('An error occurred while processing your order. Please try again.');
                            reject(error);
                        }
                    }
                });
            });
        }
    });
</script>
@endpush