@php
    $title = $article->title;
    $description = __('View article details');
@endphp

@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Articles'), 'url' => route('dashboard.articles.index')],
        ['label' => $title, 'url' => '#'],
    ]" :pageName="$title" :pageDsecript="$description" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card shadow-lg border-0">
                    <div class="card-header">
                        <h3 class="mb-0">{{ $title }}</h3>
                    </div>
                    <div class="card-body">

                        <!-- Article Meta Info -->
                        <div class="row mb-4 text-muted small">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>{{ __('Category') }}:</strong> {{ $article->category?->name ?? '-' }}</p>
                                <p class="mb-1"><strong>{{ __('Author') }}:</strong> {{ $article->author?->name ?? '-' }}</p>
                                <p class="mb-1"><strong>{{ __('Published At') }}:</strong> {{ $article->published_at?->format('Y-m-d H:i') ?? '-' }}</p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="mb-1"><strong>{{ __('Status') }}:</strong>
                                    <span class="badge {{ $article->is_published ? 'bg-success' : 'bg-warning' }}">
                                        {{ $article->is_published ? __('Published') : __('Unpublished') }}
                                    </span>
                                </p>
                                <p class="mb-1"><strong>{{ __('Tags') }}:</strong>
                                    @foreach($article->tags as $tag)
                                        <span class="badge bg-primary me-1">{{ $tag->name }}</span>
                                    @endforeach
                                    @if($article->tags->isEmpty())
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Featured Images Gallery -->
                        @if($article->media->count() > 0)
                            <div class="mb-5">
                                <h5 class="mb-3">{{ __('Featured Images') }}</h5>
                                <div class="row g-3">
                                    @foreach($article->media as $media)
                                    {{-- @dd($media) --}}
                                        <div class="col-md-4 col-sm-6">
                                            <div class="position-relative overflow-hidden rounded shadow-sm">
                                                <img src="{{ $media->getUrl() }}"
                                                     alt="Featured image"
                                                     class="img-fluid w-100"
                                                     style="height: 250px; object-fit: cover; transition: transform 0.3s;">
                                                <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-50 text-white text-center py-2"
                                                     style="transition: opacity 0.3s; opacity: 0;">
                                                    {{ $media->name }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Article Content - Exact CKEditor Output -->
                        <article class="article-content">
                            {!! $article->content !!}
                        </article>

                        <!-- Actions -->
                        <div class="d-flex justify-content-end mt-5 pt-4 border-top">
                            <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-primary me-2">
                                <i class="fa fa-edit"></i> {{ __('Edit') }}
                            </a>
                            <a href="{{ route('dashboard.articles.index') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> {{ __('Back') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')

    <link rel="stylesheet" type="text/css" href="{{ asset('dashboard/css/article-show.css') }}">
@endpush

@push('scripts')
    <script>
        // Hover effect for gallery images
        document.querySelectorAll('.overflow-hidden').forEach(el => {
            el.addEventListener('mouseenter', function() {
                this.querySelector('img').style.transform = 'scale(1.05)';
                this.querySelector('.bg-dark').style.opacity = '1';
            });
            el.addEventListener('mouseleave', function() {
                this.querySelector('img').style.transform = 'scale(1)';
                this.querySelector('.bg-dark').style.opacity = '0';
            });
        });
    </script>
@endpush
