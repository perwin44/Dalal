@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('Create Product') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.products.index')" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.products.store') }}" method="POST" class="x-form" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                <x-admin.input-text type="file" name="image" :label="__('Image')" />
                                </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="name" :label="__('Name')" />
                                </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="qty" :label="__('Quantity')" />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-text name="title" :label="__('Title')" />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-select name="category" class="select_2" :label="__('Category')">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </x-admin.input-select>
                                </div>

                                <x-admin.input-textarea name="description" id="editor" :label="__('Description')"  />

                                <x-admin.input-textarea name="information" id="editor" :label="__('Information')"  />

                                <hr>
                                <div class="col-md-6">
                                    <x-admin.input-text name="price" :label="__('Price')" />
                                </div>

                                 <div class="col-md-6">
                                    <x-admin.input-text name="offer_price" :label="__('Offer Price')" />
                                </div>
                               
                                <div class="col-4">
                                    <x-admin.input-toggle name="status" :label="__('Status')" />
                                </div>

                                <div class="col-4">
                                    <x-admin.input-toggle name="featured" :label="__('Featured')" />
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
