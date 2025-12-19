@extends('website.profile.index')

@section('body')
<div class="lg:w-3/4 md:w-2/3 md:px-3 mt-[30px] md:mt-0">
    <div class="pb-6 border-b border-gray-100 dark:border-gray-800">
        <h5 class="text-xl font-semibold">Jenny Jimenez</h5>

        <p class="text-slate-400 mt-3">I have started my career as a trainee and prove my self and achieve all
            the milestone with good guidance and reach up to the project manager. In this journey, I understand
            all the procedure which make me a good developer, team leader, and a project manager.</p>
    </div>

    <div class="grid lg:grid-cols-2 grid-cols-1 gap-[30px] pt-6">
        <div>
            <h5 class="text-xl font-semibold">Personal Details :</h5>
            <div class="mt-6">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-mail fea icon-ex-md text-slate-400 me-3">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                        </path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <div class="flex-1">
                        <h6 class="text-primary dark:text-white font-medium mb-0">Email :</h6>
                        <a href="" class="text-slate-400">jennyhot@hotmail.com</a>
                    </div>
                </div>
                </div>
        </div>

        <div class="mt-[30px] lg:mt-0">
            <h5 class="text-xl font-semibold">Experience :</h5>
            <div class="flex duration-500 hover:scale-105 shadow-sm dark:shadow-gray-800 hover:shadow-md dark:hover:shadow-gray-700 ease-in-out items-center p-4 rounded-md bg-white dark:bg-slate-900 mt-6">
                <img src="{{ asset('website/images/client/circle-logo.png') }}" class="size-16 p-4 bg-slate-50 dark:bg-slate-800 shadow-sm dark:shadow-gray-800 rounded-md" alt="">
                <div class="flex-1 content ms-4">
                    <h4 class="text-lg text-medium">Senior Web Developer</h4>
                    <p class="text-slate-400 mb-0">3 Years Experience</p>
                </div>
            </div>
        </div>
    </div>

    <h5 class="text-xl font-semibold mt-[30px]">My Articles :</h5>

    <div class="grid lg:grid-cols-3 md:grid-cols-2 mt-6 gap-[30px]">

        @foreach($articles as $article)
        <div class="group relative block overflow-hidden rounded-md shadow dark:shadow-gray-800 duration-500 bg-white dark:bg-slate-900">
            <div class="relative overflow-hidden">
                <img src="{{ $article->featured_image_url }}"
                     class="group-hover:scale-110 duration-500 w-full h-48 object-cover"
                     alt="{{ $article->title }}">
                <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 duration-500"></div>
            </div>

            <div class="p-4">
                <div class="flex justify-between mb-2">
                    <span class="text-slate-400 text-sm"><i class="uil uil-calendar-alt"></i> {{ $article->created_at->format('d M, Y') }}</span>
                    <span class="text-primary text-sm font-medium">{{ $article->category->name }}</span>
                </div>

                <a href="{{ route('articles.show', $article->id) }}" class="title h5 text-lg font-medium hover:text-primary duration-500 ease-in-out block">
                    {{ Str::limit($article->title, 40) }}
                </a>

                <p class="text-slate-400 mt-2 text-sm">
                    {{ $article->excerpt }}
                </p>

                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-link text-primary hover:text-primary-700 after:bg-primary duration-500">
                        Read More <i class="uil uil-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{-- {{ $articles->links() }} --}}
    </div>
</div>
@endsection
