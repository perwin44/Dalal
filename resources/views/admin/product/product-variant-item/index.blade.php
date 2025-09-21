@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Product Variant Item ') }}</h3>
                         <div class="card-actions">
                         <x-admin.back-button :href="route('admin.products-variants.index',$product->id)" />
                     </div>
                   
                        <div class="card-actions">
                            <a href="{{ route('admin.products-variant-item.create', ['productId' => $product->id, 'variantId' => $variant->id]) }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i>
                                {{ __('Add new') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                         <div class="mb-4">
                        <h4>Variant: {{$variant->name}}</h4>
                    </div>
                        <div class="card">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Price') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($variantItems as $variantItem) 
                                    <tr>
                                        <td>{{ $variantItem->name }}</td>
                                        <td>{{ $variantItem->price }}</td>
                                        <td>{{ $variantItem->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            
                                            <a href="{{ route('admin.products-variant-item.edit', $variantItem->id) }}"
                                            class="text-primary"><i class="ti ti-edit"></i></a>
                                            <a class="delete-item text-danger"
                                            href="{{ route('admin.products-variant-item.destroy', $variantItem->id) }}">
                                            <i class="ti ti-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No products Variant found') }}</td>
                                @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {{ $variantItems->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
