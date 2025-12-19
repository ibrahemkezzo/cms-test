{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[['label' => __('Dashboard'), 'url' => route('dashboard.index')]]" :pageName="__('Dashboard')" />
@endsection

@section('content')
<div class="container-fluid px-4 py-4">

    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-dark mb-1">{{ __('Welcome back,') }} {{ auth()->user()->name }}! 👋</h1>
            <p class="text-muted mb-0">{{ __('Here is what is happening with your blog today.') }}</p>
        </div>
        <div class="col-md-4 text-md-end d-none d-md-block">
            <span class="badge rounded-pill bg-light text-primary border px-3 py-2">
                <i class="fa fa-calendar-alt me-1"></i> {{ now()->format('D, d M Y') }}
            </span>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="avatar-md bg-primary-soft text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(13, 110, 253, 0.1);">
                            <i class="fa fa-users fs-3"></i>
                        </div>
                        <span class="badge bg-success-soft text-success">
                            <i class="fa fa-arrow-up me-1"></i> {{ $stats['users_growth'] }}%
                        </span>
                    </div>
                    <h6 class="text-muted fw-normal uppercase tracking-wider mb-1">{{ __('Total Users') }}</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($stats['users']) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="avatar-md bg-success-soft text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(25, 135, 84, 0.1);">
                            <i class="fa fa-file-alt fs-3"></i>
                        </div>
                        <span class="badge bg-success-soft text-success">
                            <i class="fa fa-arrow-up me-1"></i> {{ $stats['articles_growth'] }}%
                        </span>
                    </div>
                    <h6 class="text-muted fw-normal uppercase tracking-wider mb-1">{{ __('Total Articles') }}</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($stats['articles']) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="avatar-md bg-warning-soft text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(255, 193, 7, 0.1);">
                            <i class="fa fa-comment-alt-exclamation fs-3"></i>
                        </div>
                        <a href="{{ route('dashboard.comments.index') }}" class="btn btn-sm btn-light rounded-circle"><i class="fa fa-arrow-right"></i></a>
                    </div>
                    <h6 class="text-muted fw-normal uppercase tracking-wider mb-1">{{ __('Pending Comments') }}</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($stats['pending_comments']) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 transition-hover">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="avatar-md bg-danger-soft text-danger rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(220, 53, 69, 0.1);">
                            <i class="fa fa-envelope fs-3"></i>
                        </div>
                        <a href="{{ route('dashboard.contacts.index') }}" class="btn btn-sm btn-light rounded-circle"><i class="fa fa-arrow-right"></i></a>
                    </div>
                    <h6 class="text-muted fw-normal uppercase tracking-wider mb-1">{{ __('Unread Messages') }}</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($stats['unread_contacts']) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold mb-0"><i class="fa fa-list-ul text-primary me-2"></i> {{ __('Recent Articles') }}</h5>
                    <a href="{{ route('dashboard.articles.index') }}" class="btn btn-sm btn-outline-primary fw-bold px-3">{{ __('View All') }}</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 border-0 text-muted small text-uppercase tracking-wider">{{ __('Article Info') }}</th>
                                    <th class="py-3 border-0 text-center text-muted small text-uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th class="pe-4 py-3 border-0 text-end text-muted small text-uppercase tracking-wider">{{ __('Date') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentArticles as $article)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $article->featured_image_url ?? asset('website/images/blog/01.jpg') }}"
                                                 class="rounded-3 shadow-sm me-3" style="width: 45px; height: 45px; object-fit: cover;" alt="">
                                            <div>
                                                <a href="{{ route('articles.show', $article->slug) }}" class="d-block text-dark fw-bold text-decoration-none mb-0">
                                                    {{ Str::limit($article->title, 40) }}
                                                </a>
                                                <small class="text-muted">by {{ $article->user->name ?? 'Admin' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center py-3">
                                        @if($article->is_published)
                                            <span class="badge rounded-pill bg-success-soft text-success px-3" style="background-color: rgba(25, 135, 84, 0.1);">Published</span>
                                        @else
                                            <span class="badge rounded-pill bg-secondary-soft text-secondary px-3" style="background-color: rgba(108, 117, 125, 0.1);">Draft</span>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-end py-3">
                                        <span class="text-muted small">{{ $article->created_at->format('M d, Y') }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
                <h5 class="fw-bold mb-4 p-2"><i class="fa fa-bolt text-warning me-2"></i> {{ __('Quick Control') }}</h5>
                <div class="list-group list-group-flush border-0">
                    <a href="{{ route('dashboard.articles.create') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 p-3 d-flex align-items-center bg-light-hover">
                        <div class="icon-box rounded-3 bg-primary text-white me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa fa-plus fs-5"></i>
                        </div>
                        <span class="fw-semibold">{{ __('Write New Article') }}</span>
                    </a>

                    <a href="{{ route('dashboard.comments.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 mb-2 p-3 d-flex align-items-center bg-light-hover">
                        <div class="icon-box rounded-3 bg-warning text-white me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa fa-comment-alt fs-5"></i>
                        </div>
                        <span class="fw-semibold">{{ __('Manage Comments') }}</span>
                    </a>

                    <a href="{{ route('dashboard.settings.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 p-3 d-flex align-items-center bg-light-hover">
                        <div class="icon-box rounded-3 bg-dark text-white me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa fa-cog fs-5"></i>
                        </div>
                        <span class="fw-semibold">{{ __('Site Settings') }}</span>
                    </a>
                </div>
            </div>

            <div class="card border-0 rounded-4 shadow-lg overflow-hidden position-relative" style="background: linear-gradient(135deg, #87365b 0%, #a45c7d 100%); color: white;">
                <div class="card-body p-4 position-relative" style="z-index: 1;">
                    <h6 class="text-uppercase small fw-bold tracking-widest opacity-75 mb-3">{{ setting_get('website_name','My Blog') }}</h6>
                    <p class="mb-0 fs-6 italic">
                        "{{ __('Regularly responding to comments increases user engagement by 40%. Don\'t forget to check your pending queue!') }}"
                    </p>
                </div>
                <i class="fa fa-comment-dots position-absolute bottom-0 end-0 mb-n3 me-n3 opacity-10" style="font-size: 100px; transform: rotate(15deg);"></i>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-hover:hover { transform: translateY(-5px); transition: all 0.3s ease; }
    .bg-light-hover:hover { background-color: #f8f9fa !important; }
    .avatar-md { flex-shrink: 0; }
    .card { transition: transform 0.3s ease, shadow 0.3s ease; }
</style>
@endsection
