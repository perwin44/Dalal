@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('Create Product Variant Item') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.products-variant-item.index',['productId' => $product->id, 'variantId' => $variant->id])" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.products-variant-item.store') }}" method="POST" class="x-form" enctype="multipart/form-data">
                            @csrf
                            <div class="row">

                                <div class="form-group">
                                    <label>Variant Name</label>
                                    <input type="text" class="form-control" name="variant_name" value="{{$variant->name}}" readonly>
                                </div>

                                <div class="form-group">
                                    <input type="hidden" class="form-control" name="variant_id" value="{{$variant->id}}">
                                </div>
                                <div class="form-group">
                                    <input type="hidden" class="form-control" name="product_id" value="{{$product->id}}">
                                </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="name" :label="__('Item Name')" />
                                </div>
                                
                                <div class="col-md-6">
                                    <x-admin.input-text name="price" :label="__('Price')" />
                                </div>

                                <div class="col-4">
                                    <x-admin.input-toggle name="is_default" :label="__('Is Default')" />
                                </div>

                                <div class="col-4">
                                    <x-admin.input-toggle name="status" :label="__('Status')" />
                                </div>

                            </div>
                        </form>

                    </div>
                    <div class="card-footer text-end">
                        <x-admin.submit-button :label="__('Create')" onclick="$('.x-form').submit();" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>

    </script>
@endsection

@push('scripts')

@endpush
