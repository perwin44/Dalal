@extends('frontend.dashboard.layouts.master')

@section('content')
    <div class="wsus__dash_order_table">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5>Purchases</h5>
                <p>Your purchase Items.</p>
            </div>
            
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="sn">
                            ID
                        </th>
                        <th class="details">
                            Details
                        </th>
                        <th class="p_date">
                            Purchase Date
                        </th>
                        <th class="price">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td>#{{ $purchase->id }}</td>
                            <td>
                                <div class="d-flex">
                                    <div>
                                        {{ $purchase->user->name }}
                                    </div>
                                    <div class="ms-3 text-start">
                                        @foreach ($purchase->orderProducts as $orderProduct)
                                        <h6 class="mb-2">{{ $orderProduct->product_name }}</h6>
                                        
                                        <span>{{ $orderProduct->product->category->name }} </span>
                                        @endforeach
                                        @for($index = 0; $index < 5; $index++)
                                            <span class="d-inline-block">
                                                <i class="fa fa-star"></i>
                                            </span>
                                        @endfor
                                        {{-- <p><a href="">(write a review)</a></p> --}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p>{{ $purchase->created_at->format('d/m/Y') }}</p>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('orders.show', $purchase->id) }}" class="btn btn-sm btn-primary"><i class="ti ti-eye"></i></a>
                                {{-- <a href="{{ route('user.items.edit', $purchase->item->id) }}" class="btn btn-sm btn-success"><i class="ti ti-download"></i></a> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Data Found</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
        <div>
            {{ $purchases->links() }}
        </div>
    </div>
@endsection
