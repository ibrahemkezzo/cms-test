@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Articles'), 'url' => route('dashboard.articles.index')],
    ]" :pageName="__('Articles')" :pageDsecript="__('Manage Articles')" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h5 class="mb-0">{{ __('Total Articles') }} ({{ $articles->total() }})</h5>
                        </div>
                    </div>

                    <div class="card-header">
                        <form method="GET" action="{{ route('dashboard.articles.index') }}" class="d-flex">
                            <input type="text" name="title" class="form-control me-2"
                                placeholder="{{ __('Search by title...') }}" value="{{ request('title') }}">


                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa fa-search"></i>
                            </button>
                        </form>

                        <select onchange="window.location.href=this.value" class="form-select" style="width: auto;">
                            @foreach ([10, 25, 50, 100] as $num)
                                <option
                                    value="{{ route('dashboard.articles.index', array_merge(request()->query(), ['per_page' => $num])) }}"
                                    {{ request('per_page', 25) == $num ? 'selected' : '' }}>
                                    {{ $num }}
                                </option>
                            @endforeach
                            <option
                                value="{{ route('dashboard.articles.index', array_merge(request()->query(), ['per_page' => 'all'])) }}"
                                {{ request('per_page') == 'all' ? 'selected' : '' }}>
                                {{ __('All') }}
                            </option>
                        </select>

                        <a href="{{ route('dashboard.articles.create') }}" class="btn btn-primary mt-md-0 mt-2">
                            {{ __('Add Article') }}
                        </a>
                    </div>
                    <div class="card-header">
                        {{-- داخل card-header بعد البحث --}}

                        <div class="d-flex gap-3 flex-wrap">
                            <form method="GET" action="{{ route('dashboard.articles.index') }}"
                                class="d-flex gap-2 flex-wrap">

                                <select name="is_published" class="form-select" style="width: 180px;">
                                    <option value="">{{ __('All Status') }}</option>
                                    <option value="1" {{ request('is_published') == '1' ? 'selected' : '' }}>
                                        {{ __('Published') }}</option>
                                    <option value="0" {{ request('is_published') == '0' ? 'selected' : '' }}>
                                        {{ __('Unpublished') }}</option>
                                </select>
                                <select name="category_id" class="form-select" style="width: 180px;">
                                    <option value="">{{ __('All Categories') }}</option>
                                    @foreach (\App\Models\Category::all() as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>


                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fa fa-filter"></i> {{ __('Filter') }}
                                </button>

                                @if (request()->hasAny(['search', 'category_id' , 'is_published']))
                                    <a href="{{ route('dashboard.articles.index') }}" class="btn btn-outline-dark">
                                        {{ __('Clear') }}
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive table-desi">
                            <table class="table all-package table-category table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Image') }}</th>
                                        <th>{{ __('Title') }}</th>
                                        <th>{{ __('Category') }}</th>
                                        <th>{{ __('Author') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Published At') }}</th>
                                        <th>{{ __('Option') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($articles as $article)
                                        <tr>
                                            <td>
                                                @if ($article->media->count() > 0)
                                                    <img src="{{ $article->media->first()->getUrl() }}" alt="" class="img-fluid"
                                                        width="50">
                                                @else
                                                    <i class="fa fa-image"></i>
                                                @endif
                                            </td>
                                            <td>{{ $article->title }}</td>
                                            <td>{{ $article->category?->name ?? '-' }}</td>
                                            <td>{{ $article->author?->name ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge {{ $article->is_published ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $article->is_published ? __('Published') : __('Unpublished') }}
                                                </span>
                                            </td>
                                            <td>{{ $article->published_at?->format('Y-m-d') ?? '-' }}</td>
                                            <td class="row">
                                                <div class="col-md-10">
                                                    <x-form.action-table :model="$article" resource="dashboard.articles"
                                                        resourcePermissions="articles" />
                                                </div>
                                                <div class="col-md-10 mt-1">
                                                    <form action="{{ route('dashboard.articles.toggle-publish', $article) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-sm {{ $article->is_published ? 'btn-warning' : 'btn-success' }}">
                                                            {{ $article->is_published ? __('Unpublish') : __('Publish') }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">{{ __('No articles found') }}</td>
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
    {{ $articles->appends(request()->query())->links() }}
@endsection
