<html lang="en" class="light scroll-smooth" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="{{ setting('seo_description')  }}">
    <meta name="keywords" content="{{ setting('seo_keywords')  }}">
    <meta name="title" content="{{ setting('seo_title')  }}">
    <meta name="author" content="ibrahem kezzo">
    <link rel="icon" href="{{ setting('favicon')  }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ setting('favicon')  }}" type="image/x-icon">
    <title>{{ setting('site_name') }} - Premium Admin Panel</title>
    <meta name="website" content="https://shreethemes.in">
    <meta name="email" content="support@shreethemes.in">
    <meta name="version" content="3.1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- favicon -->
    <link rel="shortcut icon" href="{{ setting('favicon')  }}">

    <!-- Css -->
    <link href="{{ asset('website/libs/tobii/css/tobii.min.css') }}" rel="stylesheet">
    <link href="{{ asset('website/libs/tiny-slider/tiny-slider.css') }}" rel="stylesheet">
    <!-- Main Css -->
    <link href="{{ asset('website/libs/@iconscout/unicons/css/line.css') }}" type="text/css" rel="stylesheet">
    <link href="{{ asset('website/libs/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('website/css/tailwind.min.css') }}">
    <style>
        /* Custom CSS لتحسين التصميم وجعله أقرب للصورة */
        section {
            background-position: center top !important;
            /* تعديل موقع الصورة */
            background-size: cover !important;
        }

        .subcribe-form input {
            background-color: rgba(255, 255, 255, 0.9) !important;
            /* خلفية شبه شفافة للبحث */
            color: #333 !important;
            /* لون النص داخل البحث */
            border: none !important;
            /* إزالة الحدود */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
            /* ظل خفيف */
        }

        .subcribe-form button {
            background-color: #6f42c1 !important;
            /* لون أرجواني كما في الصورة */
            border-color: #6f42c1 !important;
            border-radius: 50px !important;
            /* حواف مستديرة أكثر */
            padding: 0 20px !important;
            font-weight: 600 !important;
        }

        .subcribe-form button:hover {
            background-color: #563d7c !important;
            border-color: #563d7c !important;
        }

        h3 {
            font-family: 'Roboto', sans-serif !important;
            /* خط حديث */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3) !important;
            /* ظل خفيف للعنوان */
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            h3 {
                font-size: 2rem !important;
            }

            .subcribe-form input {
                padding-right: 100px !important;
            }

            .subcribe-form button {
                right: 2px !important;
            }
        }

        /* عندما يكون الهيدر في حالة التمرير */
        #topnav.nav-sticky .buy-button .dropdown-toggle {
            color: #4f46e5 !important; /* هذا هو لون الـ Indigo أو استبدله بكود الـ Primary الخاص بك */
        }

        #topnav.nav-sticky .buy-button .dropdown-toggle .ms-2 {
            color: #1e293b !important; /* لون نص الاسم عند النزول */
        }

        /* إذا أردت تغيير لون أيقونة المستخدم أيضاً */
        #topnav.nav-sticky .buy-button .dropdown-toggle span i {
            color: #4f46e5 !important;
        }
        #topnav.nav-sticky .navigation-menu.nav-light > li > a {
            color: #3c4858 !important; /* لون الروابط عند النزول */
        }

        #topnav.nav-sticky .navigation-menu.nav-light > li:hover > a,
        #topnav.nav-sticky .navigation-menu.nav-light > li.active > a {
            color: #4f46e5 !important; /* لون الرابط النشط أو عند التمرير عليه */
        }

        .bg-indigo-600 {
            background-color: var(--color-indigo-900);
        }
    </style>


</head>

<body class="font-nunito text-base text-slate-900 dark:text-white dark:bg-slate-900">
    <!-- Loader Start -->
   <div id="preloader">
            <div id="status">
                <div class="spinner">
                    <div class="double-bounce1"></div>
                    <div class="double-bounce2"></div>
                </div>
            </div>
        </div>
    <!-- Loader End -->
        <x-partials.website.alert-message/>

    <!-- Start Navbar -->
    <x-layouts.website.header-website />
    <!--end header-->
    <!-- End Navbar -->

    <!-- Start Hero -->
    @yield('hero')



    <!--end section-->
    <!-- End Hero -->

    <!-- Start Section-->
    @yield('content')

    <!-- End -->





    <!-- Footer Start -->
        <x-layouts.website.footer-website />
    <!-- Footer End -->

    <!-- Start Cookie Popup -->
    <div
        class="cookie-popup fixed max-w-lg bottom-3 end-3 start-3 sm:start-0 mx-auto bg-white dark:bg-slate-900 shadow-sm dark:shadow-gray-800 rounded-md py-5 px-6 z-50 cookie-popup-not-accepted cookie-popup-accepted">
        <p class="text-slate-400">This website uses cookies to provide you with a great user experience. By using it,
            you accept our <a href="https://shreethemes.in" target="_blank"
                class="text-emerald-600 dark:text-emerald-500 font-semibold">use of cookies</a></p>
        <div class="cookie-popup-actions text-end">
            <button class="absolute border-none bg-none p-0 cursor-pointer font-semibold top-2 end-2"><i
                    class="uil uil-times text-slate-900 dark:text-slate-200 text-2xl"></i></button>
        </div>
    </div>
    <!--Note: Cookies Js including in plugins.init.js (path like; assets/js/plugins.init.js) and Cookies css including in _helper.scss (path like; scss/_helper.scss)-->
    <!-- End Cookie Popup -->

    <!-- Back to top -->
    <a href="#" onclick="topFunction()" id="back-to-top"
        class="back-to-top fixed text-lg rounded-full z-10 bottom-5 end-5 size-9 text-center bg-primary text-white leading-9 hidden"><i
            class="uil uil-arrow-up"></i></a>
    <!-- Back to top -->

    {{-- <!-- Switcher -->
    <div class="fixed top-[30%] -right-2 z-50">
        <span class="relative inline-block rotate-90">
            <input type="checkbox" class="checkbox opacity-0 absolute" id="chk">
            <label
                class="label bg-slate-900 dark:bg-white shadow-sm dark:shadow-gray-800 cursor-pointer rounded-full flex justify-between items-center p-1 w-14 h-8"
                for="chk">
                <i class="uil uil-moon text-[20px] text-yellow-500"></i>
                <i class="uil uil-sun text-[20px] text-yellow-500"></i>
                <span class="ball bg-white dark:bg-slate-900 rounded-full absolute top-[2px] left-[2px] size-7"></span>
            </label>
        </span>
    </div>
    <!-- Switcher --> --}}

    <!-- LTR & RTL Mode Code -->
    <div class="fixed top-[40%] -right-3 z-50">
        <a href="" id="switchRtl">
            <span
                class="py-1 px-3 relative inline-block rounded-t-md -rotate-90 bg-white dark:bg-slate-900 shadow-md dark:shadow-sm dark:shadow-gray-800 font-bold rtl:block ltr:hidden">LTR</span>
            <span
                class="py-1 px-3 relative inline-block rounded-t-md -rotate-90 bg-white dark:bg-slate-900 shadow-md dark:shadow-sm dark:shadow-gray-800 font-bold ltr:block rtl:hidden">RTL</span>
        </a>
    </div>
    <!-- LTR & RTL Mode Code -->

    <!-- JAVASCRIPTS -->
    <script src="{{ asset('website/libs/shufflejs/shuffle.min.js') }}"></script>
    <script src="{{ asset('website/libs/tobii/js/tobii.min.js') }}"></script>
    <script src="{{ asset('website/libs/tiny-slider/min/tiny-slider.js') }}"></script>
    <script src="{{ asset('website/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('website/js/plugins.init.js') }}"></script>
    <script src="{{ asset('website/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('website/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('website/libs/feather-icons/feather.min.js') }}"></script>

    <style type="text/css">
        .typewrite>.wrap {
            border-right: 0.08em solid transparent
        }
    </style>
    <script src="{{ asset('website/js/app.js') }}"></script>
    <!-- JAVASCRIPTS -->


</body>

</html>
