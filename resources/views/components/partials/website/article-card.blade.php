<div class="blog relative rounded-md shadow-sm dark:shadow-gray-800 overflow-hidden group">
    {{-- عرض الصورة باستخدام الـ Accessor أو Media Library --}}
    {{-- @dd($article,$article->featured_image_url) --}}
    <div class="relative overflow-hidden">
        <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}"
            style="max-height: 15rem;"
            class="group-hover:scale-110 duration-500 ease-in-out w-full h-56 object-cover">

        {{-- عرض القسم الخاص بالمقال --}}
        @if ($article->category)
            <div class="absolute top-4 start-4">
                <span class="bg-indigo-600 text-white text-[12px] px-2.5 py-1 font-semibold rounded-full h-5">
                    {{ $article->category->name }}
                </span>
            </div>
        @endif
    </div>

    <div class="content p-6">
        {{-- تاريخ النشر --}}
        <div class="flex justify-between mb-2">
            <span class="text-slate-400 text-sm"><i class="uil uil-calendar-alt"></i>
                {{ $article->created_at->format('M d, Y') }} </span>

        </div>

        {{-- العنوان --}}
        <a href="{{ route('articles.show', $article->slug) }}"
            class="title h5 text-lg font-medium hover:text-indigo-600 duration-500 ease-in-out block mt-2">
            {{ $article->title }}
        </a>

        {{-- مقتطف من المحتوى --}}
        <p class="text-slate-400 mt-3">
            {{ $article->excerpt }}
        </p>

        {{-- رابط المزيد --}}
        <div class="mt-4">
            <a href="{{ route('articles.show', $article->slug) }}"
                class="relative inline-block tracking-wide align-middle text-base text-center border-none after:content-[''] after:absolute after:h-px after:w-0 hover:after:w-full after:end-0 hover:after:end-auto after:bottom-0 after:start-0 after:duration-500 font-normal hover:text-indigo-600 after:bg-indigo-600 duration-500 ease-in-out">
                Read More <i class="uil uil-arrow-right"></i>
            </a>
        </div>
    </div>
</div>



