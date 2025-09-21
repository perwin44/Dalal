@php
    $orderAddress = is_string($order->order_address) 
        ? json_decode($order->order_address, true) 
        : $order->order_address;
@endphp

@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Order Details') }}</h3>
                        <div class="card-actions">
                            <x-admin.back-button :href="route('admin.orders.index')" />
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <tbody>
                                        <tr>
                                            <td><b>{{ __('Order ID') }}</b></td>
                                            <td>{{ $order->invoice_id }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('First Name') }}</b></td>
                                            <td>{{ $orderAddress['name'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Last Name') }}</b></td>
                                            <td>{{ $orderAddress['last_name'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Mobile') }}</b></td>
                                            <td>{{ $orderAddress['mobile'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Email') }}</b></td>
                                            <td>{{ $orderAddress['email'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Address 1') }}</b></td>
                                            <td>{{ $orderAddress['address1'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Address 2') }}</b></td>
                                            <td>{{ $orderAddress['address2'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Country') }}</b></td>
                                            <td>{{ $orderAddress['country'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('City') }}</b></td>
                                            <td>{{ $orderAddress['city'] ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Transaction ID') }}</b></td>
                                            <td>{{ $order->transaction->transaction_id }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Payment Method') }}</b></td>
                                            <td>{{ $order->transaction->payment_method }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Total Amount') }}</b></td>
                                            <td>${{ $order->transaction->amount }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Shipping Method') }}</b></td>
                                            <td>
                                                @php
                                                    $shippingMethod = is_string($order->shipping_method) 
                                                        ? json_decode($order->shipping_method, true) 
                                                        : $order->shipping_method;
                                                @endphp
                                                {{ $shippingMethod['name'] ?? 'N/A' }}
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <td><b>{{ __('Order Status') }}</b></td>
                                            <td>
                                                <select name="order_status" id="order_status" data-id="{{$order->id}}" class="form-control">
                                                    @foreach (config('order_status.order_status_admin',[]) as $key => $orderStatus)
                                                        <option {{$order->order_status === $key ? 'selected' : ''}} value="{{$key}}">{{$orderStatus['status']}}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ __('Payment status') }}</b></td>
                                            <td>
                                            <select name="" id="payment_status" class="form-control" data-id="{{$order->id}}">
                                                <option {{$order->payment_status === 0 ? 'selected': ''}} value="0">Pending</option>
                                                <option {{$order->payment_status === 1 ? 'selected': ''}} value="1">Completed</option>
                                            </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr>

                        <table class="table table-transparent table-responsive">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 1%"></th>
                                    <th>Product</th>
                                    <th class="text-center" style="width: 1%">Qnt</th>
                                    <th class="text-end" style="width: 1%">Unit Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderProducts as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        <p class="strong mb-1"><a target="_blank" href="{{route('product-detail', $item->product?->slug)}}">{{$item->product_name}}</a></p>
                                        <div class="text-secondary">Buyer: {{ $item->order->user->name }}</div>
                                    </td>
                                    <td class="text-center">
                                        1
                                    </td>
                                    
                                    <td class="text-end"> {{ $item->unit_price }}</td>
                                </tr>
                                @endforeach

                                <tr>
                                    <td colspan="3" class="strong text-end">Total</td>
                                    <td class="text-end">{{ $order->transaction->amount }}</td>
                                </tr>

                            </tbody>
                        </table>

              <div class="text-md-right">
                <button class="btn btn-warning btn-icon icon-left print_invoice"><i class="fas fa-print"></i> Print</button>
              </div>
                    </div>
                    <div class="card-footer text-end">

                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){

            $('#order_status').on('change', function(){
                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.order.status')}}",
                    data: {status: status, id:id},
                    success: function(data){
                        if(data.status === 'success'){
                            notyf.success(`${data.message}`);
                        }
                    },
                    error: function(data){
                        console.log(data);
                    }
                })
            })

            $('#payment_status').on('change', function(){
                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    method: 'GET',
                    url: "{{route('admin.payment.status')}}",
                    data: {status: status, id:id},
                    success: function(data){
                        if(data.status === 'success'){
                            notyf.success(`${data.message}`);
                        }
                    },
                    error: function(data){
                        console.log(data);
                    }
                })
            })

            $('.print_invoice').on('click', function(){
                let printBody = $('.invoice-print');
                let originalContents = $('body').html();

                $('body').html(printBody.html());

                window.print();

                $('body').html(originalContents);

            })
        })
    </script>
@endpush