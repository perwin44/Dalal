@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Product Reviews ') }}</h3>
                    
                   
                        <div class="card-actions">
                            
                        </div>
                    </div>
                    <div class="card-body">
                    
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Product') }}</th>
                                            <th>{{ __('User') }}</th>
                                            <th>{{ __('Rating') }}</th>
                                            <th>{{ __('Review') }}</th>
                                            <th class="w-8">{{ __('Status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($reviews as $review) 
                                    <tr>
                                        <td><a href="{{route('product-detail', $review->product->slug)}}"
                                            class="text-primary">{{ $review->product->name }}</a></td>
                                        <td>{{ $review->user->name }}</td>
                                        <td>{{ $review->rating }}</td>
                                        <td>{{ $review->review }}</td>
                                        <td>
                                            
                                            <label class="switch ">
                                            <input type="checkbox" class="toggle-status" data-id="{{ $review->id }}" {{ $review->status ? 'checked' : '' }}>
                                            <span class=" slider round"></span>
                                        </label>
                                            
                                            
                                        </td>
                                    </tr>
                                    @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No products Reviews') }}</td>
                                @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {{ $reviews->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')

    <script>
    $('.toggle-status').change(function() {
        let status = $(this).prop('checked');
        let id = $(this).data('id');

        $.ajax({
            url: "{{ route('admin.reviews.change-status') }}",
            type: "PUT",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                status: status
            },
            success: function(response) {
                console.log('Status updated successfully!');
                // Show success notification
                notyf.success(response.message);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    });
</script>
@endpush