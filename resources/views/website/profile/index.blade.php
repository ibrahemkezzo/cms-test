@extends('layouts.website')

@section('hero')
    {{-- نستخدم ارتفاعاً بسيطاً ليظهر التداخل --}}
    <x-layouts.website.hero-website height="35vh" :curv="false" :show-search="false" :show-title="false" />
@endsection

@section('content')
<section class="relative md:pb-24 pb-16">
    <div class="container relative">
        <div class="grid md:grid-cols-12 grid-cols-1 gap-[30px]">

            <div class="lg:col-span-3 md:col-span-4">
                <div class="relative md:-mt-48 -mt-32">
                    <div class="p-6 rounded-md shadow dark:shadow-gray-800 bg-white dark:bg-slate-900">
                        <div class="profile-pic text-center mb-5">
                            <input id="pro-img" name="profile-image" type="file" class="hidden" onchange="loadFile(event)">
                            <div>
                                <div class="relative size-28 mx-auto">
                                    <img src="{{ auth()->user()->profile_photo_url }}"
                                         class="rounded-full shadow dark:shadow-gray-800 ring-4 ring-slate-50 dark:ring-slate-800 object-cover w-full h-full"
                                         id="profile-image" alt="">
                                    <label class="absolute inset-0 cursor-pointer" for="pro-img"></label>
                                </div>
                                <div class="mt-4">
                                    <h5 class="text-lg font-semibold">{{ auth()->user()->name }}</h5>
                                    <p class="text-slate-400 text-sm">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 dark:border-gray-800">
                            <ul class="list-none sidebar-nav mb-0 mt-3" id="navmenu-nav">
                                <li class="navbar-item account-menu">
                                    <a href="{{ route('profile.info') }}"
                                       class="tab-link flex items-center py-2 rounded text-slate-400 active">
                                        <span class="me-2 text-[18px] mb-0"><i class="uil uil-dashboard"></i></span>
                                        <h6 class="mb-0 font-semibold">{{ __('Profile') }}</h6>
                                    </a>
                                </li>

                                <li class="navbar-item account-menu">
                                    <a href="{{ route('profile.setting') }}"
                                       class="tab-link flex items-center py-2 rounded text-slate-400">
                                        <span class="me-2 text-[18px] mb-0"><i class="uil uil-setting"></i></span>
                                        <h6 class="mb-0 font-semibold">{{ __('Settings') }}</h6>
                                    </a>
                                </li>

                                <li class="navbar-item account-menu">
                                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                        @csrf
                                        <a href="javascript:void(0)" onclick="document.getElementById('logout-form').submit();"
                                           class="flex items-center py-2 rounded text-slate-400 hover:text-red-600">
                                            <span class="me-2 text-[18px] mb-0"><i class="uil uil-power"></i></span>
                                            <h6 class="mb-0 font-semibold">{{ __('Sign Out') }}</h6>
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-9 md:col-span-8 md:mt-0 mt-8">
                {{-- <div id="profile-tab" class="tab-content transition-all duration-500">
                    @include('website.profile.taps.profile')
                </div>

                <div id="settings-tab" class="tab-content hidden transition-all duration-500">
                    @include('website.profile.taps.setting')
                </div> --}}

                @yield('body')
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function openTab(evt, tabId) {
        // 1. إخفاء جميع المحتويات مع إضافة تأثير الـ Fade
        const contents = document.getElementsByClassName("tab-content");
        for (let i = 0; i < contents.length; i++) {
            contents[i].classList.add("hidden");
        }

        // 2. إزالة كلاس Active من جميع الروابط
        const links = document.getElementsByClassName("tab-link");
        for (let i = 0; i < links.length; i++) {
            links[i].classList.remove("active", "text-indigo-600");
            links[i].classList.add("text-slate-400");
        }

        // 3. إظهار التاب المختار
        document.getElementById(tabId).classList.remove("hidden");

        // 4. إضافة كلاس Active للرابط الذي ضُغط عليه
        evt.currentTarget.classList.add("active", "text-indigo-600");
        evt.currentTarget.classList.remove("text-slate-400");
    }

    // لتغيير صورة البروفايل فور اختيارها (Preview)
    var loadFile = function(event) {
        var image = document.getElementById('profile-image');
        image.src = URL.createObjectURL(event.target.files[0]);
    };
</script>
@endpush
@push('styles')
<style>
    /* تنسيق كلاس النشط للتابات */
    .tab-link.active {
        color: #4f46e5 !important; /* لون الإنديغو */
    }
    .tab-link.active h6 {
        color: #4f46e5 !important;
    }
    .tab-link:hover {
        color: #4f46e5 !important;
    }
</style>
@endpush
