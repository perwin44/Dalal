@extends('frontend.dashboard.layouts.master')

@section('content')
    

    <!-- welcome balance Content Start -->
    <div class="welcome-balance mt-2 mb-40 flx-between gap-2">
        <div class="welcome-balance__left">
            <h4 class="welcome-balance__title mb-0">Welcome back! {{ user()->name }}</h4>
        </div>
        <div class="welcome-balance__right flx-align gap-2">
            <span class="welcome-balance__text fw-500 text-heading">Total Purchase:</span>
            <h4 class="welcome-balance__balance mb-0">{{ ($purchaseCount) }}</h4>
        </div>
    </div>
    <!-- welcome balance Content End -->

    <div class="dashboard-body__item-wrapper">

        <!-- dashboard body Item Start -->
        <div class="dashboard-body__item">
            <div class="row gy-4">
                
                <div class="col-xl-3 col-sm-6">
                    <div class="dashboard-widget green">
                        <span class="dashboard-widget__icon">
                            <i class="ti ti-basket-check"></i>
                        </span>
                        <div class="dashboard-widget__content flx-between gap-1 align-items-end">
                            <div>
                                <h4 class="dashboard-widget__number mb-1 mt-3">{{ $purchaseCount }}</h4>
                                <span class="dashboard-widget__text font-14">Total Purchase</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="dashboard-widget orange">
                        <span class="dashboard-widget__icon">
                            <i class="ti ti-star"></i>
                        </span>
                        <div class="dashboard-widget__content flx-between gap-1 align-items-end">
                            <div>
                                <h4 class="dashboard-widget__number mb-1 mt-3">{{ $reviewCounts }}</h4>
                                <span class="dashboard-widget__text font-14">Total Reviews</span>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-xl-3 col-sm-6">
                    <div class="dashboard-widget blue">
                        <span class="dashboard-widget__icon">
                            <i class="ti ti-cash"></i>
                        </span>
                        <div class="dashboard-widget__content flx-between gap-1 align-items-end">
                            <div>
                                <h4 class="dashboard-widget__number mb-1 mt-3">{{ ($totalSpent) }}</h4>
                                <span class="dashboard-widget__text font-14">Total Spent</span>
                            </div>
                        </div>
                    </div>
                </div> --}}
                
            </div>
        </div>
        <!-- dashboard body Item End -->



    </div>
@endsection
