@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Product') }}</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i>
                                {{ __('Add new') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Image') }}</th>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Quantity') }}</th>
                                            <th>{{ __('Price') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($products as $product)
                                        <tr>
                                            <td>
                                            @if($product->image)
                                                <img src="{{ asset($product->image) }}" alt="" style="max-width: 100px; height: auto;">
                                            @else
                                                <span>No Image</span>
                                            @endif
                                        </td>
                                            <td>
                                                {{ $product->name }}
                                            </td>

                                            <td>
                                                {{ $product->qty }}
                                            </td>

                                            <td>
                                                {{ $product->price }}
                                            </td>

                                            <td>{{ $product->created_at->format('d/m/Y') }}</td>
                                            <td >
                                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                                    class="text-primary"><i class="ti ti-edit"></i></a>
                                                <a class="delete-item text-danger"
                                                    href="{{ route('admin.products.destroy', $product->id) }}"><i
                                                        class="ti ti-trash"></i></a>

                                            <div class="dropdown">
                                                <a href="#" class="btn dropdown-toggle btn-primary" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-cog"></i>
                                                </a>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item" href="{{ route('admin.products-image-gallery.index', [$product->id]) }}">
                                                        <i class="far fa-heart"></i> Image Gallery
                                                    </a>
                                                    {{-- <a class="dropdown-item" href="{{ route('admin.products-variants.index', [$product->id]) }}">
                                                        <i class="far fa-file"></i> Variants
                                                    </a> --}}
                                                </div>
                                            </div>

                                            </td>
                                        </tr>
                                        @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No products found') }}</td>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
