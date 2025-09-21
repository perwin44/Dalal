@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Categories') }}</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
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
                                            <th>{{ __('Category Name') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($categories as $category)
                                        <tr>
                                            <td>@if($category->image)
                                                <img src="{{ asset($category->image) }}" alt="" style="max-width: 100px; height: auto;">
                                            @else
                                                <span>No Image</span>
                                            @endif</td>
                                            <td>
                                                {{ $category->name }}
                                            </td>
                                          
                                         
                                            <td>
                                                @if($category->status)
                                                    <span class="badge bg-green text-green-fg">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>

                                            <td>{{ $category->created_at->format('d/m/Y') }}</td>
                                            <td >
                                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                                    class="text-primary"><i class="ti ti-edit"></i></a>
                                                <a class="delete-item text-danger"
                                                    href="{{ route('admin.categories.destroy', $category->id) }}"><i
                                                        class="ti ti-trash"></i></a>
                                            </td>
                                        </tr>
                                        @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No categories found') }}</td>
                                        @endforelse

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
