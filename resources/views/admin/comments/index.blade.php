{{-- resources/views/dashboard/comments/index.blade.php --}}
@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Comments'), 'url' => route('dashboard.comments.index')],
    ]" :pageName="__('Comments')" :pageDsecript="__('Manage Comments')" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('Total Comments') }} ({{ $comments->total() }})</h5>
                    </div>

                    <div class="card-header">
                        <form method="GET" action="{{ route('dashboard.comments.index') }}" class="d-flex gap-2 flex-wrap">
                            <select name="status" class="form-select" style="width: 180px;">
                                <option value="">{{ __('All Status') }}</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                    {{ __('Approved') }}</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                    {{ __('Pending') }}</option>
                            </select>

                            {{-- <select name="article_id" class="form-select" style="width: 250px;">
                                <option value="">{{ __('All Articles') }}</option>
                                @foreach ($articles as $article)
                                    <option value="{{ $article->id }}" {{ request('article_id') == $article->id ? 'selected' : '' }}>
                                        {{ $article->title }}
                                    </option>
                                @endforeach
                            </select> --}}

                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa fa-filter"></i> {{ __('Filter') }}
                            </button>

                            @if (request()->hasAny(['status', 'article_id']))
                                <a href="{{ route('dashboard.comments.index') }}" class="btn btn-outline-dark">
                                    {{ __('Clear') }}
                                </a>
                            @endif
                        </form>

                        <select onchange="window.location.href=this.value" class="form-select" style="width: auto;">
                            @foreach ([10, 25, 50, 100] as $num)
                                <option
                                    value="{{ route('dashboard.comments.index', array_merge(request()->query(), ['per_page' => $num])) }}"
                                    {{ request('per_page', 25) == $num ? 'selected' : '' }}>
                                    {{ $num }}
                                </option>
                            @endforeach
                            <option
                                value="{{ route('dashboard.comments.index', array_merge(request()->query(), ['per_page' => 'all'])) }}"
                                {{ request('per_page') == 'all' ? 'selected' : '' }}>
                                {{ __('All') }}
                            </option>
                        </select>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Article') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Content') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($comments as $comment)
                                        <tr>
                                            <td>
                                                <a href="{{ route('articles.show', $comment->article->slug) }}"
                                                    target="_blank">
                                                    {{ Str::limit($comment->article->title, 30) }}
                                                </a>
                                            </td>
                                            <td>{{ $comment->name }}</td>
                                            <td>{{ $comment->email }}</td>
                                            <td>{{ Str::limit($comment->content, 50) }}</td>
                                            <td>
                                                <span
                                                    class="badge {{ $comment->is_approved ? 'badge-success' : 'badge-warning' }}">
                                                    {{ $comment->is_approved ? __('Approved') : __('Pending') }}
                                                </span>
                                            </td>
                                            <td>{{ $comment->created_at->format('Y-m-d H:i') }}</td>
                                            <td class="align-middle">
                                                <div class="d-flex flex-wrap gap-2 justify-content-center">
                                                    {{-- زر الاعتماد أو الرفض --}}
                                                    @if (!$comment->is_approved)
                                                        @can('approve-comments')
                                                            <form action="{{ route('dashboard.comments.approve', $comment) }}"
                                                                method="POST" class="m-0">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-success btn-action"
                                                                    title="{{ __('Approve') }}">
                                                                    <i class="fa fa-check"></i> <span
                                                                        class="d-none d-md-inline">{{ __('Approve') }}</span>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    @else
                                                        @can('reject-comments')
                                                            <form action="{{ route('dashboard.comments.reject', $comment) }}"
                                                                method="POST" class="m-0">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-warning btn-action"
                                                                    title="{{ __('Reject') }}">
                                                                    <i class="fa fa-times"></i> <span
                                                                        class="d-none d-md-inline">{{ __('Reject') }}</span>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    @endif
                                                    @can('view-comment')
                                                        {{-- زر العرض --}}
                                                        <a href="{{ route('dashboard.comments.show', $comment) }}"
                                                            class="btn btn-sm btn-outline-info btn-action"
                                                            title="{{ __('Show') }}">
                                                            <i class="fa fa-eye"></i> <span
                                                                class="d-none d-md-inline">{{ __('View') }}</span>
                                                        </a>
                                                    @endcan
                                                    {{-- زر الحذف --}}
                                                    @can('delete-comments')
                                                        <form action="{{ route('dashboard.comments.destroy', $comment) }}"
                                                            method="POST" class="m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-danger btn-action"
                                                                onclick="return confirm('{{ __('Are you sure?') }}')"
                                                                title="{{ __('Delete') }}">
                                                                <i class="fa fa-trash"></i> <span
                                                                    class="d-none d-md-inline">{{ __('Delete') }}</span>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">{{ __('No comments found') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{ $comments->appends(request()->query())->links() }}
@endsection
@push('styles')
    <style>
        /* توحيد حجم الأزرار وتنسيقها */
        .btn-action {
            min-width: 38px;
            /* للحفاظ على شكل مربع في الموبايل */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            border-radius: 6px;
            padding: 0.4rem 0.6rem;
        }

        /* تكبير العرض قليلاً في الشاشات الكبيرة ليظهر النص */
        @media (min-width: 768px) {
            .btn-action {
                min-width: 90px;
            }

            .btn-action i {
                margin-right: 5px;
                /* مسافة بين الأيقونة والنص */
            }
        }

        /* تأثيرات عند التمرير بالماوس */
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* منع التفاف الـ TD */
        td.align-middle {
            white-space: nowrap;
            width: 1%;
            /* لجعل العمود يأخذ أصغر مساحة ممكنة وتوسيع باقي الأعمدة */
        }
    </style>
@endpush
