@extends('admin.layouts.master')

@section('content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('All Shipping Rules ') }}</h3>
                        
                        <div class="card-actions">
                            <a href="{{ route('admin.shipping-rule.create') }}" class="btn btn-primary">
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
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Type') }}</th>
                                            <th>{{ __('Min_Cost') }}</th>
                                            <th>{{ __('Cost') }}</th>
                                            <th>{{ __('Date') }}</th>
                                            <th class="w-8"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($rules as $rule) 
                                    <tr>
                                        <td>{{ $rule->name }}</td>
                                        <td>{{ $rule->type }}</td>
                                        <td>{{ $rule->min_cost }}</td>
                                        <td>{{ $rule->cost }}</td>
                                        <td>{{ $rule->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            
                                            <a href="{{ route('admin.shipping-rule.edit', $rule->id) }}"
                                            class="text-primary"><i class="ti ti-edit"></i></a>
                                            <a class="delete-item text-danger"
                                            href="{{ route('admin.shipping-rule.destroy', $rule->id) }}">
                                            <i class="ti ti-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                            <td colspan="6" class="text-center text-secondary">{{ __('No shipping rules') }}</td>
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
