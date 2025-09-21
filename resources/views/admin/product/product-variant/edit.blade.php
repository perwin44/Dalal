@extends('admin.layouts.master')


@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('Update Product Variant') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.products-variants.index',$product->id)" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.products-variants.update', ['product' => $product->id, 'variant' => $variant->id]) }}" method="POST" class="x-form">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-6">
                                        <x-admin.input-text name="name" :label="__('Name')" :value="$variant->name" />
                                    </div>

                                    <div class="col-4">
                                        <x-admin.input-toggle name="status" :label="__('Status')" :checked="$variant->status" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-end">
                        <x-admin.submit-button :label="__('Update')" onclick="$('.x-form').submit();" />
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
