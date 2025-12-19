@extends('layouts.website')

@section('hero')
    {{-- تمرير راوت البحث للـ Hero ليتمكن المستخدم من البحث عن المقالات [cite: 8] --}}
    <x-layouts.website.hero-website
    :searchAction="route('articles.index')"
    :showSearch="true"
    searchName="title" 
    searchPlaceholder="{{ __('Search articles by title, content, category or tags...') }}" />
@endsection

@section('content')

    <x-layouts.website.category-filter-website />

    <div class="grid grid-cols-1 pb-8 text-center">
        <h3 class="mb-4 md:text-3xl md:leading-normal text-2xl leading-normal font-semibold">Latest Blogs</h3>
        <p class="text-slate-400 max-w-xl mx-auto">Write your own food blog with techwind that can provide everything you need to blog, news, article, etc.</p>
    </div>
    <section class="relative md:py-24 py-16">
        <div class="container relative">
            <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-[30px]">

                @forelse($articles as $article)
                    <x-partials.website.article-card :article="$article" />
                @empty
                    <div class="col-span-full text-center py-10">
                        <div class="text-gray-400 text-xl">No articles found matching your criteria.</div>
                    </div>
                @endforelse

            </div>{{-- تفعيل الترقيم (Pagination) بشكل احترافي [cite: 10, 74] --}}
            <div class="grid md:grid-cols-12 grid-cols-1 mt-8">
                <div class="md:col-span-12 text-center">
                    {{-- {{ $articles->appends(request()->input())->links('pagination::tailwind') }} --}}
                    {{ $articles->appends(request()->input())->links('components.partials.website.website-pagination') }}
                </div>
            </div>
        </div>{{-- قسم الاشتراك (يمكن تحويله لاحقاً لـ Component مستقل) --}}
        <div class="container relative md:mt-24 mt-16">
            <div class="md:flex justify-center">
                <div class="lg:w-2/3 text-center">
                    <h3 class="md:text-3xl text-2xl font-semibold mb-6">Subscribe to our weekly newsletter</h3>
                    <p class="text-slate-400 max-w-xl mx-auto">Get the latest articles and insights delivered straight to
                        your inbox.</p>

                    <div class="mt-8">
                        <form action="#" method="POST" class="relative mx-auto max-w-xl">
                            @csrf
                            <input type="email" name="email" required
                                class="py-4 pe-40 ps-6 w-full h-[50px] outline-none text-slate-900 dark:text-white rounded-full bg-white/70 dark:bg-slate-900/70 border border-gray-100 dark:border-gray-800"
                                placeholder="Enter your email..">
                            <button type="submit"
                                class="py-2 px-5 inline-block font-semibold tracking-wide absolute top-[2px] end-[3px] h-[46px] bg-indigo-600 hover:bg-indigo-700 text-white rounded-full">
                                Subscribe Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
