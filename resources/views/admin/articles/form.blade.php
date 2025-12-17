@php
    $mode = isset($article) ? 'edit' : 'create';
    $title = $mode === 'create' ? __('Create Article') : __('Edit Article');
    $description = $mode === 'create' ? __('Add a new article to the system') : __('Update article information');
    $action = $mode === 'create' ? route('dashboard.articles.store') : route('dashboard.articles.update', $article);
    $method = $mode === 'create' ? 'POST' : 'PUT';
    $categories = \App\Models\Category::pluck('name', 'id')->toArray(); // للـ select
    $tagsOptions = \App\Models\Tag::pluck('name', 'id')->toArray(); // للـ multi-select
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

                        <form action="{{ $action }}" method="POST" enctype="multipart/form-data"
                            class="needs-validation row" novalidate>
                            @csrf
                            @if ($mode === 'edit')
                                @method('PUT')
                            @endif

                            <x-form.input
                                wrapperClass="col-md-6 mb-3"
                                name="title"
                                label="Title"
                                value="{{ old('title', $article->title ?? '') }}"
                                required
                            />

                            <x-form.select
                                wrapperClass="col-md-6 mb-3"
                                name="category_id"
                                label="Category"
                                :options="$categories"
                                selected="{{ old('category_id', $article->category_id ?? '') }}"
                                placeholder="{{ __('Select Category') }}"
                                required
                            />

                            <x-form.select
                                wrapperClass="col-md-12 mb-3"
                                name="tags[]"
                                label="Tags"
                                :options="$tagsOptions"
                                selected="{{ old('tags', $article->tags->pluck('id')->toArray() ?? []) }}"
                                multiple
                            />

                            <x-form.textarea
                                wrapperClass="col-md-12 mb-3"
                                name="content"
                                label="Content"
                                value="{{ old('content', $article->content ?? '') }}"
                                id="content"
                                required
                            />

                            <x-form.file-input
                                wrapperClass="col-md-6 mb-3"
                                name="image"
                                label="Featured Image"
                                accept="image/*"
                            />
                            @if (isset($article) && $article->image)
                                <img src="{{ $article->image }}" alt="" class="img-fluid" width="100">
                            @endif

                            <x-form.checkbox-group
                                wrapperClass="col-md-6 mt-4 mb-3 form-check form-switch"
                                inputClass="form-check-input"
                                name="is_published"
                                labelItemClass="form-check-label ms-2"
                                text="{{ __('Published') }}"
                                :options="['1' => 'Published']"
                                checked="{{ old('is_published', $article->is_published ?? 0) }}"
                            />

                            <div class="d-flex justify-content-end mt-4">
                                <x-form.action-link route="dashboard.articles.index"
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

    <script src="https://cdn.tiny.cloud/1/your-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#content',
            plugins: 'image link media table',
            toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image',
            images_upload_url: '{{ route('dashboard.uploads.image') }}',
            automatic_uploads: true,
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }'
        });
    </script>
@endsection
