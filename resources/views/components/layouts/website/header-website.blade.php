<!-- Start Navbar -->
<nav id="topnav" class="defaultscroll is-sticky">
    <div class="container relative">
        <!-- Logo container-->
        <a class="logo" href="/">
            <span class="inline-block dark:hidden">
                <img src="{{ asset('website/images/logo-dark.png') }}" class="l-dark mt-5" height="24" alt="CMS Logo">
                <img src="{{ asset('website/images/logo-light.png') }}" class="l-light mt-5" height="24"
                    alt="CMS Logo">
            </span>
            <img src="{{ asset('website/images/logo-light.png') }}" height="24" class="hidden dark:inline-block mt-5"
                alt="CMS Logo">
        </a>

        <!-- End Logo container-->
        <div class="menu-extras mt-2">
            <div class="menu-item">
                <!-- Mobile menu toggle-->
                <a class="navbar-toggle" id="isToggle" onclick="toggleMenu()">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </a>
                <!-- End mobile menu toggle-->
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <ul class="buy-button list-none mb-0 mt-5">
            @guest
                <li class="inline mb-0">
                    <a href="{{ route('login') }}"
                        class="btn bg-indigo-600 hover:bg-indigo-700 border-indigo-600 hover:border-indigo-700 text-white rounded-md px-4 py-2">
                        Login
                    </a>
                </li>
            @else

                <li class="dropdown inline-block relative nav-light">
                    <button data-dropdown-toggle="dropdown"
                        class="dropdown-toggle gap-3 px-4 py-2 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center bg-primary text-white hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 duration-300 rounded-full"
                        type="button">
                        <span
                            class="size-9 inline-flex items-center justify-center tracking-wide align-middle duration-500 text-base text-center rounded-full bg-indigo-600/5 hover:bg-indigo-600 border border-indigo-600/10 text-indigo-600 hover:text-white rounded-full bg-primary  border border-primary  text-white">
                            <i data-feather="user" class="size-4"></i>
                        </span>
                        <span class="ms-2">{{ Auth::user()->name }}</span>
                    </button>
                    <!-- Dropdown menu -->
                    <div class="dropdown-menu absolute end-0 m-0 mt-4 z-10 w-44 rounded-md bg-white dark:bg-indigo-600 shadow-sm dark:shadow-gray-800 hidden"
                        onclick="event.stopPropagation();">
                        <ul class="py-2 text-start" aria-labelledby="dropdownDefault">

                            <li>
                                <a href="{{ route('profile.info') }}" class="block py-1.5 px-4 hover:text-primary"><i
                                        class="uil uil-user align-middle me-1"></i> Account</a>
                            </li>
                            @can('access-dashboard')
                                <li>
                                    <a href="{{ route('dashboard.index') }}" class="block py-1.5 px-4 hover:text-primary">

                                        <i class="uil uil-setting align-middle me-1"></i> Dashboard
                                    </a>
                                </li>
                            @endcan

                            <li class="border-t border-gray-100 dark:border-gray-800 my-2"></li>
                            <li>


                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                </form>

                                <a href="{{ route('logout') }}" class="block py-1.5 px-4 hover:text-primary cursor-pointer"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="uil uil-sign-out-alt align-middle me-1"></i>
                                    <span>{{ __('Logout') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endguest
        </ul>

        <div id="navigation">
            <!-- Navigation Menu-->
            <ul class="navigation-menu nav-light">
                <li><a href="{{ route('home') }}" class="sub-menu-item">Home</a></li>
                <li><a href="{{ route('articles.index') }}" class="sub-menu-item">Articles</a></li>
                <li class="has-submenu parent-parent-menu-item">
                    <a href="javascript:void(0)">Categories</a><span class="menu-arrow"></span>
                    <ul class="submenu">
                        <li><a href="{{ route('categories.index') }}" class="sub-menu-item" >all category</a> </li>
                        @foreach ($categories as $category)
                            <li><a href="{{ route('categories.show',$category->slug) }}" class="sub-menu-item">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ route('contact') }}" class="sub-menu-item">Contact</a></li>
            </ul><!--end navigation menu-->
        </div><!--end navigation-->
    </div><!--end container-->
</nav><!--end header-->
<!-- End Navbar -->
