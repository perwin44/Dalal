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
                     <h3 class="card-title">{{ __('Create Slider') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.slider.index')" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.slider.store') }}" method="POST" class="x-form" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                <x-admin.input-text type="file" name="image" :label="__('Image')" />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-text name="title" :label="__('Title')" />
                                </div>

                                  <x-admin.input-textarea name="description" id="editor" :label="__('Description')"  />

                                <hr>
                                <div class="col-md-12">
                                    <x-admin.input-text name="serial" :label="__('Serial')" />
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
<script src="{{ asset('assets/admin/js/ez-icon-picker.iife.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new EzIconPicker({
            selector: '.icon-picker'
        });
    });
</script>
@endpush
