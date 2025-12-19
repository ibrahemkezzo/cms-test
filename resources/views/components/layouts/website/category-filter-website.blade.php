<section class="relative md:py-24 py-16">
    <div class="container relative">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h3 class="mb-4 md:text-3xl md:leading-normal text-2xl leading-normal font-semibold">Our Categories</h3>
            <p class="text-slate-400 max-w-xl mx-auto">Explore articles by your favorite topics.</p>
        </div>

        {{-- lg:grid-cols-5 تضمن ظهور 5 عناصر كحد أقصى في السطر الواحد --}}
        <div class="grid lg:grid-cols-5 md:grid-cols-3 grid-cols-2 gap-4 justify-center">

            @foreach ($displayCategories as $category)
                <div class="group relative rounded-md shadow-md dark:shadow-gray-800 overflow-hidden h-40">
                    <img src="{{ $category->image_url }}"
                        class="group-hover:scale-110 duration-500 ease-in-out w-full h-full object-cover"
                        alt="{{ $category->name }}">

                    <div class="absolute inset-0 bg-slate-900/50 group-hover:bg-slate-900/20 duration-500"></div>

                    <div class="absolute inset-0 flex items-center justify-center">
                        <a href="{{ route('categories.show', $category->slug) }}"
                            class="text-white font-semibold text-xl z-10 hover:text-indigo-400 transition-colors duration-300 text-center px-2">
                            {{ $category->name }}
                        </a>
                    </div>
                </div>
            @endforeach

            {{-- بطاقة "عرض الكل" تظهر كعنصر خامس فقط إذا تحقق الشرط --}}
            @if ($hasMore)
                <div class="group relative rounded-md shadow-md dark:shadow-gray-800 overflow-hidden h-40">
                    <img src="{{ setting_get('category_default_image', asset('website/images/shop/categories/music.jpg')) }}"
                        class="group-hover:scale-110 duration-500 ease-in-out w-full h-full object-cover"
                        alt="View All Categories">

                    {{-- تمييز لون الخلفية لبطاقة "عرض الكل" بلمسة إنديجو --}}
                    <div class="absolute inset-0 bg-indigo-600/60 group-hover:bg-indigo-600/40 duration-500"></div>

                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <a href="{{ route('categories.index') }}"
                            class="text-white font-bold text-xl z-10 flex flex-col items-center hover:scale-110 duration-300">
                            <span class="mb-1">View All</span>
                            <i class="uil uil-arrow-right text-2xl"></i>
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>
