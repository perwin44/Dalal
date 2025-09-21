@extends('admin.payment-settings.index')

@section('payment-setting')
 <div class="col-12 col-md-9 d-flex flex-column">
        <div class="card-body">
            <h2 class="mb-4">{{ __('OMT Settings') }}</h2>
            <form action="{{route('admin.omt.update', 1)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Omt Status</label>
                    <select name="status" id="" class="form-control">
                        <option {{@$omtSetting->status === 1 ? 'selected' : ''}} value="1">Enable</option>
                        <option {{@$omtSetting->status === 0 ? 'selected' : ''}} value="0">Disable</option>
                    </select>
                </div>
    
              
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
    
    @endsection