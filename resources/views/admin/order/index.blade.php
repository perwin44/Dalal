@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('All Orders') }}</h3>
                    
                    </div>
                    <div class="card-body">
                     <div class="card">
                         <div class="table-responsive">
                             <table class="table table-vcenter card-table table-striped">
                                 <thead>
                                     <tr>
                                         <th>ID</th>
                                         <th>Buyer</th>
                                         <th>Amount</th>
                                         <th>Payment Status</th>
                                         <th class="w-1"></th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                    @forelse($orders as $order)
                                     <tr>
                                         <td>#{{ $order->invoice_id }}</td>
                                         <td>
                                            {{ $order->user->name }}
                                         </td>
                                         <td class="text-black fw-semibold">{{ $order->amount }} </td>
                                         <td>
                                           <span class="badge {{ $order->payment_status === 1 ? 'bg-success' : 'bg-warning' }} text-white">
                                            {{ $order->payment_status === 1 ? 'Complete' : 'Pending' }}
                                        </span>
                                         </td>
                                        <td class="d-flex align-items-center gap-2">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-primary">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.orders.destroy', $order->id) }}" class="text-danger delete-item">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                        </td>
                                     </tr>
                                     @empty
                                     <tr>
                                        <td>No orders found</td>
                                     </tr>
                                     @endforelse
                     
                                 </tbody>
                             </table>
                         </div>
                     </div>
                      

                    </div>
                    <div class="card-footer text-end">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
