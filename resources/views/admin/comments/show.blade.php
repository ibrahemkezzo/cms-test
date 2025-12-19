{{-- resources/views/dashboard/comments/show.blade.php --}}
@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Comments'), 'url' => route('dashboard.comments.index')],
        ['label' => __('Comment Details')],
    ]" :pageName="__('Comment Details')" :pageDsecript="__('View comment')" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('Comment Details') }}</h5>
                        <a href="{{ route('dashboard.comments.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fa fa-arrow-left"></i> {{ __('Back to List') }}
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <p><strong>{{ __('Article') }}:</strong>
                                    <a href="{{ route('articles.show', $comment->article->slug) }}" target="_blank">
                                        {{ $comment->article->title }}
                                    </a>
                                </p>
                                <p><strong>{{ __('Name') }}:</strong> {{ $comment->name }}</p>
                                <p><strong>{{ __('Email') }}:</strong> <a href="mailto:{{ $comment->email }}">{{ $comment->email }}</a></p>
                                <p><strong>{{ __('Submitted At') }}:</strong> {{ $comment->created_at->format('d M Y - H:i') }}</p>
                                <p><strong>{{ __('Status') }}:</strong>
                                    <span class="badge {{ $comment->is_approved ? 'badge-success' : 'badge-warning' }}">
                                        {{ $comment->is_approved ? __('Approved') : __('Pending') }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="mt-4">
                            <h6 class="font-semibold">{{ __('Comment Content') }}:</h6>
                            <div class="bg-gray-50 dark:bg-slate-800 p-4 rounded-md">
                                <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $comment->content }}</p>
                            </div>
                        </div>

                        <div class="mt-6 space-x-2">
                            @if(!$comment->is_approved)
                                <form action="{{ route('dashboard.comments.approve', $comment) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">{{ __('Approve') }}</button>
                                </form>
                            @else
                                <form action="{{ route('dashboard.comments.reject', $comment) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm">{{ __('Reject') }}</button>
                                </form>
                            @endif

                            <form action="{{ route('dashboard.comments.destroy', $comment) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('Are you sure you want to delete this comment?') }}')">
                                    {{ __('Delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
