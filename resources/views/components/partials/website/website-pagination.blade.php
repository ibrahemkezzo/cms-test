@if ($paginator->hasPages())
    <nav aria-label="Page navigation example">
        <ul class="inline-flex items-center -space-x-px">
            {{-- زر الصفحة السابقة --}}
            @if ($paginator->onFirstPage())
                <li>
                    <span class="size-[40px] inline-flex justify-center items-center text-slate-300 bg-white dark:bg-slate-900 rounded-s-lg border border-gray-100 dark:border-gray-800 cursor-not-allowed">
                        <i class="uil uil-angle-left text-[20px] rtl:rotate-180"></i>
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}"
                        class="size-[40px] inline-flex justify-center items-center text-slate-400 bg-white dark:bg-slate-900 rounded-s-lg hover:text-white border border-gray-100 dark:border-gray-800 hover:border-indigo-600 dark:hover:border-indigo-600 hover:bg-indigo-600 dark:hover:bg-indigo-600">
                        <i class="uil uil-angle-left text-[20px] rtl:rotate-180"></i>
                    </a>
                </li>
            @endif

            {{-- أرقام الصفحات --}}
            @foreach ($elements as $element)
                {{-- نقاط الفصل "..." --}}
                @if (is_string($element))
                    <li>
                        <span class="size-[40px] inline-flex justify-center items-center text-slate-400 bg-white dark:bg-slate-900 border border-gray-100 dark:border-gray-800">{{ $element }}</span>
                    </li>
                @endif

                {{-- روابط الصفحات --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li>
                                <span aria-current="page"
                                    class="z-10 size-[40px] inline-flex justify-center items-center text-white bg-indigo-600 border border-indigo-600 cursor-default">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}"
                                    class="size-[40px] inline-flex justify-center items-center text-slate-400 hover:text-white bg-white dark:bg-slate-900 border border-gray-100 dark:border-gray-800 hover:border-indigo-600 dark:hover:border-indigo-600 hover:bg-indigo-600 dark:hover:bg-indigo-600">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- زر الصفحة التالية --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}"
                        class="size-[40px] inline-flex justify-center items-center text-slate-400 bg-white dark:bg-slate-900 rounded-e-lg hover:text-white border border-gray-100 dark:border-gray-800 hover:border-indigo-600 dark:hover:border-indigo-600 hover:bg-indigo-600 dark:hover:bg-indigo-600">
                        <i class="uil uil-angle-right text-[20px] rtl:rotate-180"></i>
                    </a>
                </li>
            @else
                <li>
                    <span class="size-[40px] inline-flex justify-center items-center text-slate-300 bg-white dark:bg-slate-900 rounded-e-lg border border-gray-100 dark:border-gray-800 cursor-not-allowed">
                        <i class="uil uil-angle-right text-[20px] rtl:rotate-180"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
