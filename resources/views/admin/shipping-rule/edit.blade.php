@extends('admin.layouts.master')


@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                     <h3 class="card-title">{{ __('Update Shipping Rule') }}</h3>
                     <div class="card-actions">
                         <x-admin.back-button :href="route('admin.shipping-rule.index')" />
                     </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.shipping-rule.update', $shipping->id) }}" method="POST" class="x-form" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                

                                <div class="col-md-6">
                                    <x-admin.input-text name="name" :label="__('Name')" :value="$shipping->name" />
                                </div>

                                <div class="col-md-6">
                                    <x-admin.input-text name="type" :label="__('Type')" :value="$shipping->type" />
                                </div>

                                

                                <div class="col-md-12">
                                    <x-admin.input-select name="type" class="select_2 shipping-type" :label="__('Type')">
                                            <option {{$shipping->type === 'flat_cost' ? 'selected' : ''}} value="flat_cost">Flat Cost</option>
                                            <option {{$shipping->type === 'min_cost' ? 'selected' : ''}} value="min_cost">Minimum Order Amount</option>
                                    </x-admin.input-select>
                                </div>

                                <div class="col-md-12 {{$shipping->type === 'min_cost' ? '' : 'd-none'}}">
                                    <x-admin.input-text name="min_cost" :label="__('Minimum Amount')" :value="$shipping->min_cost" />
                                </div>

                                <div class="col-md-12">
                                    <x-admin.input-text name="cost" :label="__('Cost')" :value="$shipping->cost" />
                                </div>

                                
                                <div class="col-4">
                                    <x-admin.input-toggle name="status" :label="__('Status')" :checked="$shipping->status" />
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
<script>
    $(document).ready(function(){
        $('body').on('change', '.shipping-type', function(){
            let value = $(this).val();

            if(value != 'min_cost'){
                $('.min_cost').addClass('d-none')
            }else {
                $('.min_cost').removeClass('d-none')
            }
        })
    })
</script>
@endpush
