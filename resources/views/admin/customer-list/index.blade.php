@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Customers ') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Email') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Date') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($users as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <label class="form-check form-switch">
                                                <input class="form-check-input change-status" type="checkbox" data-id="{{ $user->id }}" {{ $user->status == 'active' ? 'checked' : '' }}>
                                                <span class="form-check-label">
                                                    {{ $user->status == 'active' ? 'Active' : ($user->status == 'inactive' ? 'Inactive' : 'Pending') }}
                                                </span>
                                            </label>
                                        </td>
                                        <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-secondary">{{ __('No customers found') }}</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $('body').on('click', '.change-status', function(){
                let isChecked = $(this).is(':checked');
                let id = $(this).data('id');
                console.log("ID: ", id, "Status: ", isChecked);

                $.ajax({
                    url: "{{ route('admin.customer.status-change') }}",
                    method: 'PUT',
                    data: {
                        status: isChecked,
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data){
                        notyf.success(data.message);
                    },
                    error: function(xhr, status, error){
                        console.log("Error: ", error);
                    }
                });
            });
        });
    </script>
@endpush
