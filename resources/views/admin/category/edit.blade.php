@extends('admin.layouts.master')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/ez-icon-picker.css') }}">
@endpush

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('Update Category') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.categories.index')" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="x-form" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <x-admin.image-preview width="200" src="{{ asset(($category->image)) }}" />
                                    <x-admin.input-text type="file" name="image" :label="__('Image')"  />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-text name="name" :label="__('Category Name')" :value="$category->name" />
                                </div>

                               

                                <hr>
                               
                                <div class="col-4">
                                    <x-admin.input-toggle name="status" :label="__('Status')" :checked="$category->status" />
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
<script src="{{ asset('assets/admin/js/ez-icon-picker.iife.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new EzIconPicker({
            selector: '.icon-picker'
        });
    });
</script>
@endpush
