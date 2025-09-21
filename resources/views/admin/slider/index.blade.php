@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Slider') }}</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.slider.create') }}" class="btn btn-primary">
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
                                            <th>{{ __('Title') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sliders as $slider)
                                        <tr>
                                            <td>
                                            @if($slider->image)
                                                <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}" style="max-width: 100px; height: auto;">
                                            @else
                                                <span>No Image</span>
                                            @endif
                                        </td>
                                            <td>
                                                {{ $slider->title }}
                                            </td>
                                          
                                         
                                            <td>
                                                @if($slider->status)
                                                    <span class="badge bg-green text-green-fg">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">{{ __('Inactive') }}</span>
                                                @endif
                                            </td>

                                            <td>{{ $slider->created_at->format('d/m/Y') }}</td>
                                            <td >
                                                <a href="{{ route('admin.slider.edit', $slider->id) }}"
                                                    class="text-primary"><i class="ti ti-edit"></i></a>
                                                <a class="delete-item text-danger"
                                                    href="{{ route('admin.slider.destroy', $slider->id) }}"><i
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
                        {{ $sliders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
