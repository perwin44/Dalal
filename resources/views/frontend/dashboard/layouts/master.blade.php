<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base_url" content="{{ url('/') }}">
    <meta name="csrf_token" content="{{ csrf_token() }}">
    <!-- Title -->
    <title> {{ config('settings.site_name') }}</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ config('settings.favicon') }}">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.min.css') }}">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/fontawesome-all.min.css') }}">
    <!-- Slick -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/slick.css') }}">
    <!-- magnific popup -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/magnific-popup.css') }}">
    <!-- line awesome -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/line-awesome.min.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <!-- Select 2 -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/select2.min.css') }}">

    <!-- Bootstrap Tagsinput -->
    <link href="{{ asset('assets/admin/css/bootstrap-tagsinput.css') }}" rel="stylesheet" />
    <!-- Tabler Icons CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/3.21.0/tabler-icons.min.css"
        integrity="sha512-XrgoTBs7P5YtpkeKqKOKkruURsawIaRrhe8QrcWeMnFeyRZiOcRNjBAX+AQeXOvx9/9fSY32dVct1PccRoCICQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Main css -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}">

    @stack('styles')

<style>
.hidden {
    display: none !important; /* !important to override Bootstrap */
}
.mobile-menu {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100%;
    overflow-y: auto;
    background: #fff;
    z-index: 1050;
    box-shadow: 2px 0 5px rgba(0,0,0,0.2);
}
.dashboard-sidebar {
    overflow-y: scroll;
    height: 100vh;
}

/* Mobile-specific styles to allow body scrolling when sidebar is open */
@media (max-width: 991.98px) {
    .dashboard-sidebar.d-block {
        display: block !important;
        overflow-y: visible !important;
        height: auto !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        z-index: 1040 !important;
        background: #fff !important;
        box-shadow: 2px 0 5px rgba(0,0,0,0.2) !important;
        width: 250px !important;
        max-height: 100vh !important;
        transform: translateX(0) !important;
        transition: transform 0.3s ease !important;
    }

    /* Ensure body can scroll when sidebar is open on mobile */
    body {
        overflow-y: auto !important;
        position: static !important;
        height: auto !important;
    }

    /* Override any conflicting styles from main.css */
    .dashboard.d-block .dashboard-sidebar {
        overflow-y: visible !important;
        height: auto !important;
    }

    /* Ensure the dashboard body can scroll */
    .dashboard-body {
        overflow-y: auto !important;
        height: auto !important;
    }

    /* Force sidebar visibility on mobile when d-block is applied */
    .dashboard-sidebar.d-block {
        visibility: visible !important;
        opacity: 1 !important;
        pointer-events: auto !important;
    }

    /* Hide sidebar when d-none is applied */
    .dashboard-sidebar.d-none {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    /* Override any transform that might be hiding the sidebar */
    .dashboard-sidebar {
        transform: none !important;
    }

    /* Ensure the sidebar content is visible */
    .dashboard-sidebar.d-block .dashboard-sidebar__inner {
        display: block !important;
        visibility: visible !important;
    }
}
.sidebar-list__link.active {
    background-color: #f8f9fa;
    color: #007bff;
    font-weight: bold;
}
</style>

</head>

<body>

    <!--==================== Preloader Start ====================-->
    <div class="loader-mask">
        <div class="loader">
            <div></div>
            <div></div>
        </div>
    </div>
    <!--==================== Preloader End ====================-->

    <!--==================== Overlay Start ====================-->
    <div class="overlay"></div>
    <!--==================== Overlay End ====================-->

    <!--==================== Sidebar Overlay End ====================-->
    <div class="side-overlay"></div>
    <!--==================== Sidebar Overlay End ====================-->

    <!--==================== Menu Overlay Start ====================-->
    <div id="menuOverlay" class="overlay"></div>
    <!--==================== Menu Overlay End ====================-->

    <!-- ==================== Scroll to Top End Here ==================== -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
    <!-- ==================== Scroll to Top End Here ==================== -->

    <!-- ==================== Mobile Menu Start Here ==================== -->
    <div class="mobile-menu d-lg-none d-block">
        <button type="button" class="close-button"> <i class="las la-times"></i> </button>
        <div class="mobile-menu__inner">
            <a href="index.html" class="mobile-menu__logo">
                <img src="assets/images/logo/logo-two.png" alt="Logo" class="white-version">
            </a>
            <div class="mobile-menu__menu">
                <div class="header-right__inner d-lg-none my-3 gap-1 d-flex flx-align">
                    <a href="cart.html" class="header-right__button cart-btn position-relative">
                        <i class="ti ti-basket"></i>
                        <span class="qty-badge font-12">0</span>
                    </a>

                    <div class="dropdown">
                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="assets/images/icons/user.svg" alt="">
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Sign Up</a></li>
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                        </ul>
                    </div>
                </div>

                <ul class="nav-menu flx-align nav-menu--mobile">
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Home</a>
                        <ul class="nav-submenu">
                            <li class="nav-submenu__item">
                                <a href="index.html" class="nav-submenu__link"> Home One</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="index-two.html" class="nav-submenu__link"> Home Two</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="index-three.html" class="nav-submenu__link"> Home Three</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Products</a>
                        <ul class="nav-submenu">
                            <li class="nav-submenu__item">
                                <a href="all-product.html" class="nav-submenu__link"> All Products</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="product-details.html" class="nav-submenu__link"> Product Details</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Pages</a>
                        <ul class="nav-submenu">
                            <li class="nav-submenu__item">
                                <a href="profile.html" class="nav-submenu__link"> Profile</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="cart.html" class="nav-submenu__link"> Shopping Cart</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="cart-personal.html" class="nav-submenu__link"> Mailing Address</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="cart-payment.html" class="nav-submenu__link"> Payment Method</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="cart-thank-you.html" class="nav-submenu__link"> Preview Order</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="dashboard.html" class="nav-submenu__link"> Dashboard</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Blog</a>
                        <ul class="nav-submenu">
                            <li class="nav-submenu__item">
                                <a href="blog.html" class="nav-submenu__link"> Blog</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="blog-details.html" class="nav-submenu__link"> Blog Details</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="blog-details-sidebar.html" class="nav-submenu__link"> Blog Details
                                    Sidebar</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item">
                        <a href="contact.html" class="nav-menu__link">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- ==================== Mobile Menu End Here ==================== -->

    <!-- ================================== Dashboard Start =========================== -->
    <section class="dashboard">
        <div class="dashboard__inner d-flex">

            <!-- ===================== Dashboard Sidebar Start ======================= -->
            @include('frontend.dashboard.layouts.sidebar')
            <!-- ===================== Dashboard Sidebar End ======================= -->

            <div class="dashboard-body">

                <!-- Dashboard Nav Start -->
                <div class="dashboard-nav bg-white flx-between gap-md-3 gap-2">
                    <div class="dashboard-nav__left flx-align gap-md-3 gap-2">

                        <button type="button" id="sidebar-toggle-bar" class="icon-btn bar-icon text-heading bg-gray-seven flx-center">
                            <i class="las la-bars"></i>
                        </button>
                        <button type="button" id="sidebar-toggle-arrow" class="icon-btn arrow-icon text-heading bg-gray-seven flx-center">
                            <img src="{{ asset('frontend/assets/images/icons/angle-right.svg') }}" alt="" id="arrow-icon">
                        </button>

                        

                        <!-- Toggle Button -->
                        {{-- <button type="button" id="menuToggle" class="icon-btn bar-icon text-heading bg-gray-seven flx-center">
                            <i class="las la-bars"></i>
                        </button> --}}




                        {{-- <form action="#" class="search-input d-sm-block d-none">
                            <span class="icon">
                                <img src="assets/images/icons/search-dark.svg" alt="" class="white-version">
                                <img src="assets/images/icons/search-dark-white.svg" alt=""
                                    class="dark-version">
                            </span>
                            <input type="text" class="common-input common-input--md common-input--bg pill w-100"
                                placeholder="Search here...">
                        </form> --}}
                    </div>
                    
                </div>
                <!-- Dashboard Nav End -->


                <div class="dashboard-body__content">

                    @yield('content')
                </div>

                <!-- ====================== Dashboard Footer Start ======================== -->
                {{-- <div class="dashboard-footer bottom-footer-two mt-32 border-0 bg-white">
                    <div class="bottom-footer__inner flx-between gap-3">
                        <p class="bottom-footer__text font-14"> Copyright © 2024 DigiMart, All rights reserved.</p>

                    </div>
                </div> --}}
                <!-- ====================== Dashboard Footer End ======================== -->


            </div>
        </div>
    </section>
    <!-- ================================== Dashboard End =========================== -->

    <!-- Jquery js -->
    <script src="{{ asset('assets/frontend/js/jquery-3.7.1.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ asset('assets/frontend/js/boostrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assets/frontend/js/select2.min.js') }}"></script>

    <!-- TinyMce  -->
    <script src="{{ asset('assets/frontend/js/tinymce/tinymce.min.js') }}"></script>

    <!-- Bootstrap Tagsinput  -->
    <script src="{{ asset('assets/admin/js/bootstrap-tagsinput.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

    <!-- dashboard js -->
    <script src="{{ asset('assets/frontend/js/default/dashboard.js') }}"></script>

     <script>
        document.addEventListener('DOMContentLoaded', function () {
            const barToggle = document.getElementById('sidebar-toggle-bar');
            const arrowToggle = document.getElementById('sidebar-toggle-arrow');
            const arrowIcon = document.getElementById('arrow-icon');
            const menuOverlay = document.getElementById('menuOverlay');
            const sidebar = document.querySelector('.dashboard-sidebar');
            const sidebarClose = document.querySelector('.dashboard-sidebar__close');

            // Function to open the menu/sidebar
            function openMenu() {
                console.log('openMenu called, window width:', window.innerWidth);
                if (window.innerWidth < 992) {
                    console.log('Mobile mode: opening sidebar');
                    // Mobile: toggle sidebar - remove all conflicting classes first
                    sidebar.classList.remove('d-none', 'd-lg-none', 'd-lg-block');
                    sidebar.classList.add('d-block');
                    menuOverlay.classList.add('active');
                    // Ensure body can scroll on mobile
                    document.body.style.overflow = 'auto';
                    document.body.style.position = 'static';
                    document.body.style.height = 'auto';
                    localStorage.setItem('menuOpen', 'true');
                    // Change bar icon to times
                    const barIcon = barToggle.querySelector('i');
                    barIcon.classList.remove('la-bars');
                    barIcon.classList.add('la-times');
                    // Change arrow icon to left
                    arrowIcon.src = '{{ asset("frontend/assets/images/icons/angle-left.svg") }}';
                    console.log('Sidebar classes after opening:', sidebar.className);
                    console.log('Sidebar computed style display:', window.getComputedStyle(sidebar).display);
                } else {
                    console.log('Desktop mode: opening sidebar');
                    // Desktop: toggle sidebar visibility
                    sidebar.classList.remove('d-lg-none', 'd-none');
                    sidebar.classList.add('d-lg-block');
                    localStorage.setItem('sidebarOpen', 'true');
                    // Change arrow icon to left
                    arrowIcon.src = '{{ asset("frontend/assets/images/icons/angle-left.svg") }}';
                }
            }

            // Function to close the menu/sidebar
            function closeMenu() {
                console.log('closeMenu called, window width:', window.innerWidth);
                if (window.innerWidth < 992) {
                    console.log('Mobile mode: closing sidebar');
                    // Mobile: hide sidebar - reset to original state
                    sidebar.classList.remove('d-block', 'd-lg-block');
                    sidebar.classList.add('d-none', 'd-lg-block');
                    menuOverlay.classList.remove('active');
                    // Reset body styles
                    document.body.style.overflow = '';
                    document.body.style.position = '';
                    document.body.style.height = '';
                    localStorage.setItem('menuOpen', 'false');
                    // Change bar icon to bars
                    const barIcon = barToggle.querySelector('i');
                    barIcon.classList.remove('la-times');
                    barIcon.classList.add('la-bars');
                    // Change arrow icon to right
                    arrowIcon.src = '{{ asset("frontend/assets/images/icons/angle-right.svg") }}';
                    console.log('Sidebar classes after closing:', sidebar.className);
                    console.log('Sidebar computed style display:', window.getComputedStyle(sidebar).display);
                } else {
                    console.log('Desktop mode: closing sidebar');
                    // Desktop: hide sidebar
                    sidebar.classList.remove('d-lg-block', 'd-block');
                    sidebar.classList.add('d-lg-none');
                    localStorage.setItem('sidebarOpen', 'false');
                    // Change arrow icon to right
                    arrowIcon.src = '{{ asset("frontend/assets/images/icons/angle-right.svg") }}';
                }
            }

            // Function to toggle sidebar
            function toggleSidebar() {
                console.log('toggleSidebar called, window width:', window.innerWidth);
                console.log('Sidebar classes before toggle:', sidebar.className);
                if (window.innerWidth < 992) {
                    console.log('Mobile mode toggle');
                    // Mobile
                    if (sidebar.classList.contains('d-block')) {
                        console.log('Sidebar has d-block, closing');
                        closeMenu();
                    } else {
                        console.log('Sidebar does not have d-block, opening');
                        openMenu();
                    }
                } else {
                    console.log('Desktop mode toggle');
                    // Desktop
                    if (sidebar.classList.contains('d-lg-block')) {
                        console.log('Sidebar has d-lg-block, closing');
                        closeMenu();
                    } else {
                        console.log('Sidebar does not have d-lg-block, opening');
                        openMenu();
                    }
                }
            }

            // Check if menu/sidebar was open before page load
            if (window.innerWidth < 992) {
                if (localStorage.getItem('menuOpen') === 'true') {
                    openMenu();
                } else if (localStorage.getItem('menuOpen') === null) {
                    // Default to closed
                    localStorage.setItem('menuOpen', 'false');
                    closeMenu();
                } else {
                    closeMenu();
                }
            } else {
                if (localStorage.getItem('sidebarOpen') === 'false') {
                    closeMenu();
                } else {
                    // Default to open on desktop
                    localStorage.setItem('sidebarOpen', 'true');
                    openMenu();
                }
            }

            // Add event listeners to both buttons
            barToggle.addEventListener('click', toggleSidebar);
            arrowToggle.addEventListener('click', toggleSidebar);

            // Close sidebar when sidebar close button is clicked
            if (sidebarClose) {
                sidebarClose.addEventListener('click', closeMenu);
            }

            // Close menu when overlay is clicked
            menuOverlay.addEventListener('click', closeMenu);

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    // Desktop: ensure sidebar state is maintained
                    if (localStorage.getItem('sidebarOpen') === 'false') {
                        sidebar.classList.remove('d-lg-block');
                        sidebar.classList.add('d-lg-none');
                    } else {
                        sidebar.classList.remove('d-lg-none');
                        sidebar.classList.add('d-lg-block');
                    }
                    menuOverlay.classList.remove('active');
                    document.body.style.overflow = ''; // Re-enable scrolling
                } else {
                    // Mobile: ensure sidebar is hidden by default
                    sidebar.classList.remove('d-lg-block', 'd-lg-none');
                    sidebar.classList.add('d-none');
                    if (localStorage.getItem('menuOpen') === 'true') {
                        openMenu();
                    }
                }
            });

            // Close menu when Escape key is pressed
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            // Keep menu open when clicking on links
            const sidebarLinks = document.querySelectorAll('.dashboard-sidebar .sidebar-list__link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    // Keep menu open
                    localStorage.setItem('menuOpen', 'true');
                    localStorage.setItem('sidebarOpen', 'true');
                });
            });
        });
    </script>
    
    
    @stack('scripts')
</body>

</html>

