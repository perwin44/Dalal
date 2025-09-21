@extends('admin.layouts.master')


@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('Update Product') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.products.index')" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="x-form" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                <x-admin.image-preview width="200" src="{{ asset(($product->image)) }}" />
                                <x-admin.input-text type="file" name="image" :label="__('Image')"  />
                            </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="name" :label="__('Name')" :value="$product->name" />
                                </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="qty" :label="__('Quantity')" :value="$product->qty" />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-text name="title" :label="__('Title')" :value="$product->title" />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-select name="category" class="select_2" :label="__('Category')">
                                        @foreach ($categories as $category)
                                            <option @selected($category->id == $product->category_id ? 'selected' : '') value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </x-admin.input-select>
                                </div>

                                <x-admin.input-textarea name="description" id="editor" :label="__('Description')" :value="$product->description" />

                                <x-admin.input-textarea name="information" id="editor" :label="__('Information')" :value="$product->information" />


                                <hr>

                                <div class="col-md-6">
                                    <x-admin.input-text name="price" :label="__('Price')" :value="$product->price"/>
                                </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="offer_price" :label="__('Offer Price')" :value="$product->offer_price"/>
                                </div>
                                
                                <div class="col-4">
                                    <x-admin.input-toggle name="status" :label="__('Status')" :checked="$product->status" />
                                </div>

                                <div class="col-4">
                                    <x-admin.input-toggle name="featured" :label="__('Featured')" :checked="$product->featured" />
                                </div>

                            </div>
                            {{-- <button type="submit">submit</button> --}}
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
