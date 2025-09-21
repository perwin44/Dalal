<div class="dashboard-sidebar d-lg-block d-none">
    <button type="button" class="dashboard-sidebar__close d-lg-none d-flex"><i class="las la-times"></i></button>
    <div class="dashboard-sidebar__inner">
        <a href="{{ url('/') }}" class="logo mb-48">
            <img src="{{ asset(config('settings.logo')) }}" alt="" class="white-version">
        </a>
        <a href="{{ url('/') }}" class="logo logo_icon favicon mb-48">
            <img src="{{ asset('assets/frontend/images/thumbs/dashboard_sidebar_icon.png') }}" alt="">
        </a>

        <!-- Sidebar List Start -->
        <ul class="sidebar-list">
            <li class="sidebar-list__item">
                <a href="{{ route('home') }}" class="sidebar-list__link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <span class="sidebar-list__icon">
                        <i class="ti ti-home sidebar-icon"></i>
                    </span>
                    <span class="text">Home</span>
                </a>
            </li>
            <li class="sidebar-list__item">
                <a href="{{ route('dashboard') }}" class="sidebar-list__link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="sidebar-list__icon">
                        <i class="ti ti-device-heart-monitor"></i>
                    </span>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-list__item">
                <a href="{{ route('profile') }}" class="sidebar-list__link {{ request()->routeIs('profile') ? 'active' : '' }}">
                    <span class="sidebar-list__icon">
                        <i class="ti ti-user"></i>
                    </span>
                    <span class="text">Profile</span>
                </a>
            </li>

            <li class="sidebar-list__item">
                <a href="{{ route('orders.index') }}" class="sidebar-list__link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                    <span class="sidebar-list__icon">
                        <i class="ti ti-basket-check"></i>
                    </span>
                    <span class="text">Purchases</span>
                </a>
            </li>

            <li class="sidebar-list__item">
                <a href="{{ route('transactions.index') }}" class="sidebar-list__link {{ request()->routeIs('transactions.index') ? 'active' : '' }}">
                    <span class="sidebar-list__icon">
                        <i class="ti ti-transaction-dollar"></i>
                    </span>
                    <span class="text">Transactions</span>
                </a>
            </li>


            <li class="sidebar-list__item">
                <a href="{{ route('review.index') }}" class="sidebar-list__link {{ request()->routeIs('review.index') ? 'active' : '' }}">
                    <span class="sidebar-list__icon">
                        <i class="ti ti-stars"></i>
                    </span>
                    <span class="text">Reviews</span>
                </a>
            </li>

            <li class="sidebar-list__item">
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="javascript:;" class="sidebar-list__link"
                        onclick="event.preventDefault();
                                                this.closest('form').submit();">
                        <span class="sidebar-list__icon">
                            <i class="ti ti-logout"></i>
                        </span>
                        <span class="text">{{ __('Logout') }}</span>
                    </a>
                </form>
            </li>
        </ul>
        <!-- Sidebar List End -->

    </div>
</div>
