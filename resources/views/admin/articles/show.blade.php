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
            <div class="col-lg-10 col-xl-8">
                <div class="card shadow-lg border-0">
                    <div class="card-header">
                        <h5>{{ $title }}</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>{{ __('Category') }}:</strong> {{ $article->category?->name ?? '-' }}</p>
                        <p><strong>{{ __('Author') }}:</strong> {{ $article->author?->name ?? '-' }}</p>
                        <p><strong>{{ __('Status') }}:</strong> {{ $article->is_published ? __('Published') : __('Unpublished') }}</p>
                        <p><strong>{{ __('Published At') }}:</strong> {{ $article->published_at?->format('Y-m-d H:i') ?? '-' }}</p>
                        <p><strong>{{ __('Tags') }}:</strong> {{ $article->tags->pluck('name')->join(', ') ?: '-' }}</p>
                        @if ($article->image)
                            <img src="{{ $article->image }}" alt="Featured Image" class="img-fluid mb-3">
                        @endif
                        <div class="mb-3">{!! $article->content !!}</div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-primary me-2">{{ __('Edit') }}</a>
                            <a href="{{ route('dashboard.articles.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
