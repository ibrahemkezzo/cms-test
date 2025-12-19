{{-- resources/views/website/articles/show.blade.php --}}
@extends('layouts.website')

@section('hero')
    <x-layouts.website.hero-website height="10vh" :curv="false" :show-search="false" title="{{ $article->title }}" />
@endsection

@section('content')
    <section class="relative md:pb-24 md:pt-40 pb-16 pt-36">
        <div class="container relative">
            <div class="grid md:grid-cols-12 grid-cols-1 gap-[30px]">
                <div class="lg:col-span-8 md:col-span-6">
                    <div class="p-6 rounded-md shadow-sm dark:shadow-gray-800">
                        <div class="relative">
                            <div class="tiny-single-item">
                                <!-- Assuming gallery images from media; adapt if needed -->
                                @foreach ($article->media as $media)
                                    <div class="tiny-slide"><img src="{{ $media->getUrl() }}" class="rounded-md"
                                            alt="{{ $article->title }}"></div>
                                @endforeach
                                @if ($article->media->isEmpty())
                                    <div class="tiny-slide"><img src="{{ $article->featured_image_url }}" class="rounded-md"
                                            alt="{{ $article->title }}"></div>
                                @endif
                            </div>
                        </div>

                        <div class="text-center mt-12">
                            <span
                                class="bg-indigo-600 inline-block text-white text-xs font-semibold px-2.5 py-0.5 rounded-full h-5">{{ $article->category->name ?? 'Uncategorized' }}</span>
                            <h3 class="my-3 text-[26px] font-semibold">{{ $article->title }}</h3>

                            <ul class="list-none mt-6">

                                <li class="inline-block font-semibold text-slate-400 mx-4">
                                    <span class="text-slate-900 dark:text-white block">Date:</span>
                                    <span class="block">{{ $article->published_at?->format('d M, Y') }}</span>
                                </li>
                                <!-- Add reading time if needed -->
                            </ul>
                        </div>

                        <div class="mt-6">
                            {!! $article->content !!} <!-- Render HTML content safely -->
                        </div>
                    </div>

                    <!-- Comments Section (Leave as is, non-functional for now) -->
                    <div class="p-6 rounded-md shadow-sm dark:shadow-gray-800 mt-8">
                        <h5 class="text-lg font-semibold">Comments:</h5>
                        @foreach ($article->comments as $comment)
                            <div class="mt-8">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <img src="{{ asset('website/images/client/01.jpg') }}"
                                            class="size-11 rounded-full shadow-sm" alt="">
                                        <div class="ms-3 flex-1">
                                            <a href=""
                                                class="text-lg font-semibold hover:text-indigo-600 duration-500">{{$comment->name}}</a>
                                            <p class="text-sm text-slate-400">{{ $comment->created_at }}</p>
                                        </div>
                                    </div>
                                    {{-- <a href="" class="text-slate-400 hover:text-indigo-600 duration-500 ms-5"><i
                                            class="mdi mdi-reply"></i> Reply</a> --}}
                                </div>
                                <div
                                    class="p-4 bg-gray-50 dark:bg-slate-800 rounded-md shadow-sm dark:shadow-gray-800 mt-6">
                                    <p class="text-slate-400 italic">{{$comment->content}}</p>
                                </div>
                            </div>
                        @endforeach
                        <!-- Sample comments; implement real later -->

                        <!-- More sample comments... -->

                        <!-- Comment Form (Non-functional placeholder) -->
                        <h5 class="text-lg font-semibold mt-6">Leave A Comment:</h5>
                        <form action="{{ route('comments.store', $article) }}" method="POST" class="mt-8">
                            @csrf
                            <div class="grid lg:grid-cols-12 lg:gap-6">
                                <div class="lg:col-span-6 mb-5">
                                    <input name="name" id="name" type="text"
                                        class="form-input w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-indigo-600 dark:border-gray-800 dark:focus:border-indigo-600 focus:ring-0"
                                        placeholder="Name :">
                                </div>

                                <div class="lg:col-span-6 mb-5">
                                    <input name="email" id="email" type="email"
                                        class="form-input w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-indigo-600 dark:border-gray-800 dark:focus:border-indigo-600 focus:ring-0"
                                        placeholder="Email :">
                                </div>
                            </div>

                            <div class="grid grid-cols-1">
                                <div class="mb-5">
                                    <textarea name="content" id="comments"
                                        class="form-input w-full py-2 px-3 h-28 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 focus:border-indigo-600 dark:border-gray-800 dark:focus:border-indigo-600 focus:ring-0"
                                        placeholder="Message :"></textarea>
                                </div>
                            </div>
                            <button type="submit" id="submit" name="send"
                                class="py-2 px-5 inline-block font-semibold tracking-wide border align-middle duration-500 text-base text-center bg-indigo-600 hover:bg-indigo-700 border-indigo-600 hover:border-indigo-700 text-white rounded-md">Send
                                Message</button>
                        </form>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-4 md:col-span-6">
                    <div class="sticky top-20">
                        <h5
                            class="text-lg font-semibold bg-gray-50 dark:bg-slate-800 shadow-sm dark:shadow-gray-800 rounded-md p-2 text-center">
                            Author</h5>
                        <div class="text-center mt-8">
                            <img src="{{ asset('website/images/client/05.jpg') }}"
                                class="size-24 mx-auto rounded-full shadow-sm" alt="">

                            <a href=""
                                class="text-lg font-semibold hover:text-indigo-600 duration-500 mt-5">{{ $article->author->name ?? 'Anonymous' }}</a>
                            <p class="text-slate-400">Author</p>
                        </div>

                        <h5
                            class="text-lg font-semibold bg-gray-50 dark:bg-slate-800 shadow-sm dark:shadow-gray-800 rounded-md p-2 text-center mt-8">
                            Tags Cloud</h5>
                        <ul class="list-none text-center mt-8">
                            @foreach ($article->tags as $tag)
                                <li class="inline-block m-2"><i
                                        class="px-3 py-1 text-slate-400 hover:text-white text-white bg-gray-50 dark:bg-slate-800 text-sm bg-indigo-600 bg-indigo-600 rounded-md shadow-sm dark:shadow-gray-800 duration-500">{{ $tag->name }}</i>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Related Articles (Replaced Recent Posts) -->
                        <h5
                            class="text-lg font-semibold bg-gray-50 dark:bg-slate-800 shadow-sm dark:shadow-gray-800 rounded-md p-2 text-center mt-8">
                            Related Articles</h5>
                        <ul class="list-none mt-8">
                            @forelse($relatedArticles as $related)
                                <li class="flex items-center mt-4">
                                    <img src="{{ $related->featured_image_url }}"
                                        class="h-16 rounded-md shadow-sm dark:shadow-gray-800" alt="{{ $related->title }}">

                                    <div class="ms-3">
                                        <a href="{{ route('articles.show', $related->slug) }}"
                                            class="font-semibold hover:text-indigo-600">{{ $related->title }}</a>
                                        <p class="text-sm text-slate-400">{{ $related->published_at->format('d M, Y') }}
                                        </p>
                                    </div>
                                </li>
                            @empty
                                <li class="text-center text-slate-400">No related articles found.</li>
                            @endforelse
                        </ul>

                        <!-- Social Links (Keep as is) -->
                    </div>
                </div>
            </div><!--end grid-->
        </div><!--end container-->

        <!-- Subscription Section (Keep as is) -->
        <div class="container relative md:mt-24 mt-16">
            <!-- ... existing subscription form ... -->
        </div><!--end container-->
    </section><!--end section-->
@endsection
