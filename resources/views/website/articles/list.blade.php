{{-- resources/views/website/articles/list.blade.php --}}
{{-- Shared view for articles index and category show (DRY, best practice) --}}
@extends('layouts.website')

@section('hero')
    <x-layouts.website.hero-website
    :searchAction="route('articles.index')"
    :showSearch="true"
    searchName="title" 
    searchPlaceholder="{{ __('Search articles by title, content, category or tags...') }}" />
@endsection

@section('content')
    <section class="relative md:py-24 py-16">
        <div class="container relative">
            <!-- Dynamic Category Title (updated via JS when filtering) -->
            <div id="page-title" class="text-center mb-8">
                <h2 id="category-title" class="text-3xl font-semibold">
                    {{ $category ? $category->name : 'All Articles' }}
                </h2>
            </div>

            <div class="grid md:grid-cols-12 grid-cols-1 gap-[30px]">
                <!-- Main Content Grid -->
                <div class="lg:col-span-8 md:col-span-6">
                    <div id="articles-grid" class="grid lg:grid-cols-2 grid-cols-1 gap-[30px]">
                        @forelse($articles as $article)
                            <x-partials.website.article-card :article="$article" />
                        @empty
                            <div class="col-span-full text-center py-10">
                                <div class="text-gray-400 text-xl">No articles found.</div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="grid md:grid-cols-12 grid-cols-1 mt-8">
                        <div id="pagination-container" class="md:col-span-12 text-center">
                            {{ $articles->links('components.partials.website.website-pagination') }}
                        </div>
                    </div>
                </div>

                <!-- Sidebar with Dynamic Category Filter -->
                <div class="lg:col-span-4 md:col-span-6">
                    <div class="sticky top-20">
                        <h5 class="text-lg font-semibold bg-gray-50 dark:bg-slate-800 shadow-sm dark:shadow-gray-800 rounded-md p-2 text-center">
                            Categories
                        </h5>
                        <ul id="category-list" class="mt-4 space-y-2">
                            <li>
                                <a href="#"
                                   data-category-id=""
                                   data-category-name="All Articles"
                                   class="block px-4 py-2 text-slate-700 hover:text-white hover:bg-indigo-600 rounded-md {{ !request('category_id') ? 'bg-indigo-600 text-white' : '' }}">
                                    All Categories
                                </a>
                            </li>
                            @foreach($categories as $categoryItem)
                                <li>
                                    <a href="#"
                                       data-category-id="{{ $categoryItem->id }}"
                                       data-category-name="{{ $categoryItem->name }}"
                                       class="block px-4 py-2 text-slate-700 hover:text-white hover:bg-indigo-600 rounded-md {{ request('category_id') == $categoryItem->id ? 'bg-indigo-600 text-white' : '' }}">
                                        {{ $categoryItem->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vanilla JS for Dynamic Filtering + Update Title + URL + Pagination Fix -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categoryLinks = document.querySelectorAll('#category-list a');
            const articlesGrid = document.getElementById('articles-grid');
            const paginationContainer = document.getElementById('pagination-container');
            const categoryTitle = document.getElementById('category-title');
            const baseUrl = '{{ route('articles.index') }}'; // Frontend base route for articles

            categoryLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();

                    const categoryId = this.getAttribute('data-category-id');
                    const categoryName = this.getAttribute('data-category-name') || 'All Articles';

                    // Update active class
                    categoryLinks.forEach(l => l.classList.remove('bg-indigo-600', 'text-white'));
                    this.classList.add('bg-indigo-600', 'text-white');

                    // Update page title dynamically
                    categoryTitle.textContent = categoryName;

                    // Update URL with history.pushState (keeps on articles.index with ?category_id=)
                    const newUrl = categoryId ? `${baseUrl}?category_id=${categoryId}` : baseUrl;
                    history.pushState({ categoryId }, '', newUrl);

                    // Fetch articles via AJAX
                    fetch(`/api/articles?category_id=${categoryId}`)
                        .then(response => response.json())
                        .then(data => {
                            // Clear current grid
                            articlesGrid.innerHTML = '';

                            // Render new articles
                            if (data.articles.length === 0) {
                                articlesGrid.innerHTML = `
                                    <div class="col-span-full text-center py-10">
                                        <div class="text-gray-400 text-xl">No articles found.</div>
                                    </div>
                                `;
                            } else {
                                data.articles.forEach(article => {
                                    const card = `
                                        <div class="blog relative rounded-md shadow-sm dark:shadow-gray-800 overflow-hidden">
                                            <img src="${article.featured_image_url ?? 'assets/images/blog/01.jpg'}" alt="${article.title}" class="h-48 w-full object-cover">

                                            <div class="content p-6">
                                                <a href="/articles/${article.slug}" class="title h5 text-lg font-medium hover:text-indigo-600 duration-500 ease-in-out block">
                                                    ${article.title}
                                                </a>
                                                <p class="text-slate-400 mt-3">${article.excerpt ?? 'No excerpt available'}</p>

                                                <div class="mt-4">
                                                    <a href="/articles/${article.slug}" class="relative inline-block tracking-wide align-middle text-base text-center border-none after:content-[''] after:absolute after:h-px after:w-0 hover:after:w-full after:end-0 hover:after:end-auto after:bottom-0 after:start-0 after:duration-500 font-normal hover:text-indigo-600 after:bg-indigo-600 duration-500 ease-in-out">
                                                        Read More <i class="uil uil-arrow-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                    articlesGrid.innerHTML += card;
                                });
                            }

                            // Update pagination HTML and fix links to point to frontend route
                            let paginationHtml = data.pagination;
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(paginationHtml, 'text/html');
                            const links = doc.querySelectorAll('a');
                            links.forEach(a => {
                                const href = new URL(a.href);
                                const page = href.searchParams.get('page');
                                a.href = `${baseUrl}?category_id=${categoryId}&page=${page}`;
                            });
                            paginationContainer.innerHTML = doc.body.innerHTML;
                        })
                        .catch(error => {
                            console.error('Error fetching articles:', error);
                            articlesGrid.innerHTML = '<div class="col-span-full text-center py-10 text-red-500">Error loading articles.</div>';
                        });
                });
            });

            // Handle browser back/forward to reload correct category
            window.addEventListener('popstate', function (event) {
                const urlParams = new URLSearchParams(window.location.search);
                const categoryId = urlParams.get('category_id') || '';
                // Find and click the corresponding link
                const link = document.querySelector(`a[data-category-id="${categoryId}"]`);
                if (link) link.click();
            });
        });
    </script>
@endsection
