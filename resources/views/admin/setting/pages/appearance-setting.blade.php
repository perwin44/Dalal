@extends('admin.setting.master')

@section('setting_content')
    <div class="col-12 col-md-9 d-flex flex-column">
        <div class="card-body">
            <h2 class="mb-4">{{ __('General Settings') }}</h2>
            <form action="{{ route('admin.settings.appearance-setting.update') }}" method="POST" id="x-form">
                @csrf
                @method('PUT')
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="form-group">
                                <label>Site Color</label>
                                <input type="text" class="form-control colorpickerinput" name="site_color" value="{{ config('settings.site_color') }}">
                            </div>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-end">
                <x-admin.submit-button :label="__('Save')" onclick="$('#x-form').submit();" />
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        $(".colorpickerinput").colorpicker({
            format: 'hex',
            component: '.input-group-append',
        });
    </script>
@endpush

{{-- #ffd333 --}}