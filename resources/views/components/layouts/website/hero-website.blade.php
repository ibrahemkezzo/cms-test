<section class="relative table w-full py-20 bg-center bg-no-repeat bg-cover"
         style="background-image: url('{{ $backgroundImage }}'); height: {{ $height }};">

    <div class="absolute inset-0 bg-indigo-600 opacity-80"></div>

    <div class="container relative h-full flex items-center justify-center">
        <div class="grid grid-cols-1 text-center w-full">

            {{-- التحكم في عرض العنوان --}}
            @if($showTitle)
                <h3 class="mb-6 md:text-4xl text-3xl md:leading-normal leading-normal font-medium text-white">
                    {!! $title !!}
                </h3>
            @endif

            {{-- التحكم في عرض شريط البحث --}}
            @if($showSearch)
                <div class="text-center subcribe-form mt-4 pt-2">
                    <form action="{{ $searchAction }}" method="GET" class="relative mx-auto max-w-xl">
                        <input type="text"
                               id="help"
                               name="{{ $searchName }}"
                               value="{{ request($searchName) }}"
                               class="py-4 pe-40 ps-6 w-full h-[50px] outline-none text-slate-900 dark:text-white rounded-full bg-white opacity-70 dark:bg-slate-900 border border-gray-100 dark:border-gray-800"
                               placeholder="{{ $placeholder }}">

                        <button type="submit"
                                class="py-2 px-5 inline-block font-semibold tracking-wide align-middle duration-500 text-base text-center absolute top-[2px] end-[3px] h-[46px] bg-primary hover:bg-primary-700 border border-primary hover:border-primary-700 text-white rounded-full">
                            Search
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</section>
@if ($curv)
    <div class="relative">
        <div class="shape absolute sm:-bottom-px -bottom-[2px] start-0 end-0 overflow-hidden z-1 text-white dark:text-slate-900">
            <svg class="w-full h-auto scale-[2.0] origin-top" viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
            </svg>
        </div>
    </div>
@endif
