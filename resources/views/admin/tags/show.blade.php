@php
    $title = $tag->name;
    $description = __('View tag details');
@endphp

@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Tags'), 'url' => route('dashboard.tags.index')],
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
                        <p><strong>{{ __('Slug') }}:</strong> {{ $tag->slug }}</p>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('dashboard.tags.edit', $tag) }}" class="btn btn-primary me-2">{{ __('Edit') }}</a>
                            <a href="{{ route('dashboard.tags.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
