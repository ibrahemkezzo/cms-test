@php
    $mode = isset($tag) ? 'edit' : 'create';
    $title = $mode === 'create' ? __('Create Tag') : __('Edit Tag');
    $description = $mode === 'create' ? __('Add a new tag to the system') : __('Update tag information');
    $action = $mode === 'create' ? route('dashboard.tags.store') : route('dashboard.tags.update', $tag);
    $method = $mode === 'create' ? 'POST' : 'PUT';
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

                        <form action="{{ $action }}" method="POST" class="needs-validation row" novalidate>
                            @csrf
                            @if ($mode === 'edit')
                                @method('PUT')
                            @endif

                            <x-form.input
                                wrapperClass="col-md-12 mb-3"
                                name="name"
                                label="Name"
                                value="{{ old('name', $tag->name ?? '') }}"
                                required
                            />

                            <div class="d-flex justify-content-end mt-4">
                                <x-form.action-link route="dashboard.tags.index"
                                    class="btn btn-secondary me-2 mt-4" label="Cancel" />
                                <x-form.action-button type="submit" divClass="text-end mt-4"
                                    label="{{ $mode === 'edit' ? __('Update') : __('Create') }}" icon="fa fa-check"
                                    buttonClass="btn btn-primary" />
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
