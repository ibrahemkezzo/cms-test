@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Tags'), 'url' => route('dashboard.tags.index')],
    ]" :pageName="__('Tags')" :pageDsecript="__('Manage Tags')" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h5 class="mb-0">{{ __('Total Tags') }} ({{ $tags->total() }})</h5>
                        </div>
                    </div>

                    <div class="card-header">
                        <form method="GET" action="{{ route('dashboard.tags.index') }}" class="d-flex">
                            <input type="text" name="search" class="form-control me-2" placeholder="{{ __('Search tag...') }}" value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa fa-search"></i>
                            </button>
                        </form>

                        <select onchange="window.location.href=this.value" class="form-select" style="width: auto;">
                            @foreach ([10, 25, 50, 100] as $num)
                                <option value="{{ route('dashboard.tags.index', array_merge(request()->query(), ['per_page' => $num])) }}"
                                    {{ request('per_page', 25) == $num ? 'selected' : '' }}>
                                    {{ $num }}
                                </option>
                            @endforeach
                            <option value="{{ route('dashboard.tags.index', array_merge(request()->query(), ['per_page' => 'all'])) }}"
                                {{ request('per_page') == 'all' ? 'selected' : '' }}>
                                {{ __('All') }}
                            </option>
                        </select>

                        <a href="{{ route('dashboard.tags.create') }}" class="btn btn-primary mt-md-0 mt-2">
                            {{ __('Add Tag') }}
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive table-desi">
                            <table class="table all-package table-category table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Slug') }}</th>
                                        <th>{{ __('Option') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($tags as $tag)
                                        <tr>
                                            <td>{{ $tag->name }}</td>
                                            <td>{{ $tag->slug }}</td>
                                            <td>
                                                <x-form.action-table :model="$tag" resource="dashboard.tags" resourcePermissions="tags" />
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">{{ __('No tags found') }}</td>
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
    {{ $tags->links() }}
@endsection
