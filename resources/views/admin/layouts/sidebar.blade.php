<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
            aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="javascript:;">
                <img src="{{ asset(config('settings.logo')) }}" width="110" height="32" alt="{{ config('setting.site_name') }}" class="navbar-brand-image">
            </a>
        </h1>
        <div class="navbar-nav flex-row d-lg-none">

            <div class="d-none d-lg-flex">
                <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode"
                    data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <!-- Download SVG icon from http://tabler-icons.io/i/moon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                    </svg>
                </a>
                <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode"
                    data-bs-toggle="tooltip" data-bs-placement="bottom">
                    <!-- Download SVG icon from http://tabler-icons.io/i/sun -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                        <path
                            d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                    </svg>
                </a>

            </div>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                    aria-label="Open user menu">
                    <span class="avatar avatar-sm" style="background-image: url({{ asset(admin()->avatar) }})"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{ admin()->name }}</div>
                        <div class="mt-1 small text-secondary">Admin</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">

                    <a href="{{ route('admin.profile.index') }}" class="dropdown-item">{{ __('Profile') }}</a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.settings.index') }}" class="dropdown-item">{{ __('Settings') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="javascript:;" onclick="event.preventDefault(); this.closest('form').submit();"
                            class="dropdown-item">{{ __('Logout') }}</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ setSidebarActive(['admin.dashboard']) }}"
                        href="{{ route('admin.dashboard') }}">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <i class="ti ti-home sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Home
                        </span>
                    </a>
                </li>


                
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ setSidebarActive(['admin.categories.index', 'admin.sub-categories.index']) == 'active' ? 'show' : '' }}"
                            href="#navbar-layout" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                            aria-expanded="true">
                            <span
                                class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/layout-2 -->
                                <i class="ti ti-list sidebar-icon"></i>
                            </span>
                            <span class="nav-link-title">
                                {{ __('Manage Categories') }}
                            </span>
                        </a>
                        <div
                            class="dropdown-menu {{ setSidebarActive(['admin.categories.index', 'admin.sub-categories.index']) == 'active' ? 'show' : '' }}">
                            <div class="dropdown-menu-columns">
                                <div class="dropdown-menu-column">
                                    <a class="dropdown-item {{ setSidebarActive(['admin.categories.index']) }}"
                                        href="{{ route('admin.categories.index') }}">
                                        {{ __('Main Categories') }}
                                    </a>

                                    
                                </div>
                            </div>
                        </div>
                    </li>


                       <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ setSidebarActive(['admin.products.index']) == 'active' ? 'show' : '' }}"
                            href="#navbar-layout" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                            aria-expanded="true">
                            <span
                                class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/layout-2 -->
                                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-brand-databricks"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17l9 5l9 -5v-3l-9 5l-9 -5v-3l9 5l9 -5v-3l-9 5l-9 -5l9 -5l5.418 3.01" /></svg>
                                <i class=""></i>
                            </span>
                            <span class="nav-link-title">
                                {{ __('Manage Products') }}
                            </span>
                        </a>
                        <div
                            class="dropdown-menu {{ setSidebarActive(['admin.products.index']) == 'active' ? 'show' : '' }}">
                            <div class="dropdown-menu-columns">
                                <div class="dropdown-menu-column">
                                    <a class="dropdown-item {{ setSidebarActive(['admin.products.index']) }}"
                                        href="{{ route('admin.products.index') }}">
                                        {{ __('Main Products') }}
                                    </a>

                                    
                                </div>
                            </div>
                        </div>
                    </li>
                

                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ setSidebarActive(['admin.orders.index']) == 'active' ? 'show' : '' }}"
                        href="#navbar-layout" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button"
                        aria-expanded="true">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <i class="ti ti-truck-delivery sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Manage Orders
                        </span>
                    </a>
                    <div
                        class="dropdown-menu {{ setSidebarActive(['admin.orders.index']) == 'active' ? 'show' : '' }}">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.orders.index']) }}"
                                    href="{{ route('admin.orders.index') }}">
                                    Orders
                                    {{-- <span class="badge badge-sm bg-yellow-lt text-uppercase ms-auto">0</span> --}}
                                </a>
                                
                            </div>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle
                        {{ setSidebarActive([
                            'admin.shipping-rule.index',
                            
                        ]) == 'active' ? 'show' : '' }}"
                            href="#navbar-layout" data-bs-toggle="dropdown" data-bs-auto-close="false"
                            role="button" aria-expanded="true">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <i class="ti ti-ticket"></i>
                            </span>
                            <span class="nav-link-title">
                                Ecommerce
                            </span>
                        </a>
                        <div class="dropdown-menu
                        {{ setSidebarActive([
                            'admin.shipping-rule.index',
                        ]) == 'active' ? 'show' : '' }}">
                            <div class="dropdown-menu-columns">
                                <div class="dropdown-menu-column">
                            

                                    <a class="dropdown-item {{ setSidebarActive(['admin.shipping-rule.index']) }}" href="{{ route('admin.shipping-rule.index') }}">
                                        Shipping Rule
                                    </a>

                                </div>
                            </div>
                        </div>
                    </li>

                
                <li class="nav-item">
                    <a class="nav-link {{ setSidebarActive(['admin.payment-settings.index']) }}" href="{{ route('admin.payment-settings.index') }}">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <i class="ti ti-database-dollar sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Payment Setting
                        </span>
                    </a>
                </li>
                
                


                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ setSidebarActive([
                    'admin.slider.index',
                    'admin.featured-categories-section.index',
                    'admin.highlighted-products-section.index',
                    'admin.monthly-picked-products-section.index',
                    'admin.featured-author-section.index',
                    'admin.card-section.index',
                    'admin.banner-section.index',
                    'admin.footer-section.index',
                    'admin.contact-section.index',
                    'admin.counter-section.index'
                    
                    ]) == 'active' ? 'show' : '' }}" href="#navbar-layout" data-bs-toggle="dropdown"
                        data-bs-auto-close="false" role="button" aria-expanded="true">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/layout-2 -->
                            <i class="ti ti-layout sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            {{ __('Sections') }}
                        </span>
                    </a>
                    <div class="dropdown-menu {{ setSidebarActive([
                    'admin.slider.index',
                    'admin.featured-categories-section.index',
                    'admin.highlighted-products-section.index',
                    'admin.monthly-picked-products-section.index',
                    'admin.featured-author-section.index',
                    'admin.card-section.index',
                    'admin.banner-section.index',
                    'admin.footer-section.index',
                    'admin.contact-section.index',
                    'admin.counter-section.index'
                    
                    ]) == 'active' ? 'show' : '' }}">
                        <div class="dropdown-menu-columns">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.slider.index']) }}" href="{{ route('admin.slider.index') }}">
                                    {{ __('Slider') }}
                                </a>
                            </div>

                            <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.banner-section.index']) }}" href="{{ route('admin.banner-section.index') }}">
                                    {{ __('Banner Section') }}
                                </a>
                            </div>

                            <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.card-section.index']) }}" href="{{ route('admin.card-section.index') }}">
                                    {{ __('Card Section') }}
                                </a>
                            </div>

                             {{-- <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.featured-categories-section.index']) }}"
                                    href="{{ route('admin.featured-categories-section.index') }}">
                                    {{ __('Featured Categories') }}
                                </a>
                            </div> --}}

                           {{-- <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.highlighted-products-section.index']) }}"
                                    href="{{ route('admin.highlighted-products-section.index') }}">
                                    {{ __('Highlighted Products') }}
                                </a>
                            </div> --}}

                            {{-- <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.monthly-picked-products-section.index']) }}"
                                    href="{{ route('admin.monthly-picked-products-section.index') }}">
                                    {{ __('Monthly Picks') }}
                                </a>
                            </div> --}}

                            {{-- <div class="dropdown-menu-column {{ setSidebarActive(['admin.featured-author-section.index']) }}">
                                <a class="dropdown-item" href="{{ route('admin.featured-author-section.index') }}">
                                    {{ __('Featured Author') }}
                                </a>
                            </div> --}}

                             {{-- <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.counter-section.index']) }}" href="{{ route('admin.counter-section.index') }}">
                                    {{ __('Counter Section') }}
                                </a>
                            </div> --}}

                            
                           {{-- <div class="dropdown-menu-column">
                                <a class="dropdown-item {{ setSidebarActive(['admin.contact-section.index']) }}" href="{{ route('admin.contact-section.index') }}">
                                    {{ __('Contact Section') }}
                                </a>
                            </div> --}}
                        </div>
                    </div>
                </li>
                
                
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle
                        {{ setSidebarActive([
                            'admin.reviews.index',
                            
                        ]) == 'active' ? 'show' : '' }}"
                            href="#navbar-layout" data-bs-toggle="dropdown" data-bs-auto-close="false"
                            role="button" aria-expanded="true">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <i class="ti ti-basket-bolt sidebar-icon"></i>
                            </span>
                            <span class="nav-link-title">
                                Product Review
                            </span>
                        </a>
                        <div class="dropdown-menu
                        {{ setSidebarActive([
                            'admin.reviews.index',
                        ]) == 'active' ? 'show' : '' }}">
                            <div class="dropdown-menu-columns">
                                <div class="dropdown-menu-column">
                            

                                    <a class="dropdown-item {{ setSidebarActive(['admin.reviews.index']) }}" href="{{ route('admin.reviews.index') }}">
                                        Product Reviews
                                    </a>

                                </div>
                            </div>
                        </div>
                    </li>


                
                <li class="nav-item">
                    <a class="nav-link {{ setSidebarActive(['admin.social-links.index']) }}" href="{{ route('admin.social-links.index') }}">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <i class="ti ti-link-plus sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Social Links
                        </span>
                    </a>
                </li>
                

               {{-- @if (canAccess(['manage banner']))
                <li class="nav-item">
                    <a class="nav-link {{ setSidebarActive(['admin.banner.index']) }}" href="{{ route('admin.banner.index') }}">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <i class="ti ti-ad sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Banner
                        </span>
                    </a>
                </li>
                @endif--}}

                

                <li class="nav-item">
                    <a class="nav-link {{ setSidebarActive(['admin.customer.index']) }}" href="{{ route('admin.customer.index') }}">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <i class="ti ti-layout-grid-add sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Customers
                        </span>
                    </a>
                </li>
                

                
                
                <li class="nav-item ">
                    <a class="nav-link {{ setSidebarActive(['admin.settings.index']) }}" href="{{ route('admin.settings.index') }}">
                        <span
                            class="nav-link-icon d-md-none d-lg-inline-block"><!-- Download SVG icon from http://tabler-icons.io/i/home -->
                            <i class="ti ti-settings sidebar-icon"></i>
                        </span>
                        <span class="nav-link-title">
                            Settings
                        </span>
                    </a>
                </li>
                


            </ul>
        </div>
    </div>
</aside>

<!-- Navbar -->
<header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
    <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
            aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="navbar-nav flex-row order-md-last ">
            <div class="d-none d-md-flex me-4">
                <a href="?theme=dark" class="nav-link px-0 hide-theme-dark " data-bs-toggle="tooltip"
                    data-bs-placement="bottom" aria-label="Enable dark mode"
                    data-bs-original-title="Enable dark mode">
                    <!-- Download SVG icon from http://tabler-icons.io/i/moon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"></path>
                    </svg>
                </a>
                <a href="?theme=light" class="nav-link px-0 hide-theme-light" data-bs-toggle="tooltip"
                    data-bs-placement="bottom" aria-label="Enable light mode"
                    data-bs-original-title="Enable light mode">
                    <!-- Download SVG icon from http://tabler-icons.io/i/sun -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path>
                        <path
                            d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7">
                        </path>
                    </svg>
                </a>

            </div>
            <div class="nav-item dropdown">
                <a href="javascript:;" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                    aria-label="Open user menu" aria-expanded="false">
                    <span class="avatar avatar-sm" style="background-image: url({{ asset(admin()?->avatar) }})"></span>
                    <div class="d-none d-xl-block ps-2">
                        <div>{{ admin()?->name }}</div>
                        <div class="mt-1 small text-secondary">{{ admin()?->email }}</div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    
                    <a href="{{ route('admin.profile.index') }}" class="dropdown-item">{{ __('Profile') }}</a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.settings.index') }}" class="dropdown-item">{{ __('Settings') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="javascript:;" onclick="event.preventDefault(); this.closest('form').submit();"
                            class="dropdown-item">{{ __('Logout') }}</a>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu">

        </div>
    </div>
</header>
