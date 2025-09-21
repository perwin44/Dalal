@extends('frontend.dashboard.layouts.master')

@section('content')
    <div class="wsus__dash_order_table">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5>{{ __('Item Details') }}</h5>
                <p>{{ __('Your items information') }}.</p>
            </div>
            <div>
                <a href="{{ route('orders.index') }}" class="btn btn-primary">{{ __('Go Back') }}</a>


            </div>
        </div>
        <div class="table-responsive">
            <table class="table">
                <tbody>
                    <tr>
                        <td><b>{{ __(' Author Name') }}</b></td>
                        <td class="text-start">{{ $purchaseItem->user->name }}</td>
                    </tr>
                    <tr>
                        <td><b>{{ __('Author Last Name') }}</b></td>
                        <td class="text-start">{{ $purchaseItem->user->last_name }}</td>
                    </tr>

                    <tr>
                        <td><b>{{ __('Item Id') }}</b></td>
                        <td class="text-start">#{{ $purchaseItem->invoice_id }}</td>
                    </tr>

                    <tr>
                        <td><b>{{ __('Item Name') }}</b></td>
                        @foreach ($purchaseItem->orderProducts as $orderProduct)
                        <td class="text-start">{{ $orderProduct->product_name }}</td>
                        @endforeach
                    </tr>

                    <tr>
                        <td><b>{{ __('Item Url') }}</b></td>
                        @foreach ($purchaseItem->orderProducts as $orderProduct)
                        <td class="text-start"><a href="{{route('product-detail', $orderProduct->product->slug)}}">{{$orderProduct->product_name}}</a></td>
                        @endforeach
                    </tr>
                    
                    <tr>
                        <td><b>{{ __('Total Item Purchase') }}</b></td>
                        
                        <td class="text-start">${{ $purchaseItem->transaction->amount }}</td>
                        
                    </tr>

                    <tr>
                        <td><b>{{ __('Purchase Date') }}</b></td>
                        <td class="text-start">{{ $purchaseItem->created_at->format('d/m/Y') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
@endsection
