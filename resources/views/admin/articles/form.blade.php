@php
    $mode = isset($article) ? 'edit' : 'create';
    $title = $mode === 'create' ? __('Create Article') : __('Edit Article');
    $description = $mode === 'create' ? __('Add a new article to the system') : __('Update article information');
    $action = $mode === 'create' ? route('dashboard.articles.store') : route('dashboard.articles.update', $article);
    $method = $mode === 'create' ? 'POST' : 'PUT';
    $categories = \App\Models\Category::pluck('name', 'id')->toArray();
    $existingTags = \App\Models\Tag::pluck('name')->toArray(); // للـ autocomplete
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

                            <x-form.input wrapperClass="col-md-6 mb-3" name="title" label="Title"
                                value="{{ old('title', $article->title ?? '') }}" required />

                            <x-form.select wrapperClass="col-md-6 mb-3" name="category_id" label="Category"
                                :options="$categories" selected="{{ old('category_id', $article->category_id ?? '') }}"
                                placeholder="{{ __('Select Category') }}" required />

                            <!-- Advanced Tags Input with Tagging Support -->

                            <div class="col-md-12 mb-4">

                                <label for="tags-input">{{ __('Tags') }}</label>

                                <div class="tags-input-wrapper border rounded p-2 {{ $errors->has('tags') ? 'border-danger' : 'border' }}"
                                    style="min-height: 50px; background: #f8f9fa;">
                                    <div id="tags-container" class="d-inline-block">
                                        @if ($mode === 'edit')
                                            @foreach ($article->tags as $tag)
                                                <span class="badge bg-primary me-1 mb-1 p-2">
                                                    {{ $tag->name }}
                                                    <input type="hidden" name="tags[]" value="{{ $tag->id }}">
                                                    <i class="fa fa-times text-white ms-2 tag-remove"
                                                        style="cursor:pointer;"></i>
                                                </span>
                                            @endforeach
                                        @endif

                                        {{-- عرض التاغات الجديدة من old input إذا كان هناك خطأ فاليديشن --}}
                                        @if (old('tags'))
                                            @foreach ((array) old('tags') as $tagValue)
                                                @php
                                                    // إذا كان رقم (ID موجود)، نحاول جلب الاسم، وإلا نعرض القيمة كما هي (تاغ جديد)
                                                    $tagName = is_numeric($tagValue)
                                                        ? \App\Models\Tag::find($tagValue)?->name
                                                        : $tagValue;
                                                @endphp
                                                @if ($tagName)
                                                    <span class="badge bg-primary me-1 mb-1 p-2">
                                                        {{ $tagName }}
                                                        <input type="hidden" name="tags[]" value="{{ $tagValue }}">
                                                        <i class="fa fa-times text-white ms-2 tag-remove"
                                                            style="cursor:pointer;"></i>
                                                    </span>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>

                                    <input type="text" id="tags-input" class="border-0 outline-none"
                                        style="background:transparent; width: 200px;"
                                        placeholder="{{ __('Type tag and press Enter...') }}" autocomplete="off">
                                </div>

                                {{-- عرض رسائل الخطأ للحقل tags --}}
                                @error('tags')
                                    <div class="text-danger small mt-1">
                                        <i class="fa fa-exclamation-triangle"></i> {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted d-block mt-1">
                                    {{ __('You can add new tags by typing and pressing Enter') }}
                                </small>
                            </div>


                            <x-form.ck-editor wrapperClass="col-md-12 mb-3" name="content" label="Content"
                                value="{{ old('content', $article->content ?? '') }}" />

                            <x-form.input wrapperClass="col-md-12 mb-3" name="featured_images[]" type="file"
                                label="Featured Images" class="form-control" multiple accept="image/*" required />
                            <small class="text-muted">{{ __('You can upload multiple featured images') }}</small>

                            <x-form.checkbox-group wrapperClass="col-md-6 mt-4 mb-3 form-check form-switch"
                                inputClass="form-check-input" name="is_published" labelItemClass="form-check-label ms-2"
                                text="{{ __('Published') }}" :options="['1' => 'Published']"
                                checked="{{ old('is_published', $article->is_published ?? 0) }}" />

                            <div class="d-flex justify-content-end mt-4">
                                <x-form.action-link route="dashboard.articles.index" class="btn btn-secondary me-2 mt-4"
                                    label="Cancel" />
                                <x-form.action-button type="submit" divClass="text-end mt-4"
                                    label="{{ $mode === 'edit' ? __('Update') : __('Create') }}" icon="fa fa-check"
                                    buttonClass="btn btn-primary" />
                            </div>
                        </form>
                        <!-- Featured Images (Multiple via HasMedia) -->
                        <div class="col-md-12 mb-3">

                            @if ($mode === 'edit' && $article->media->count() > 0)
                                <div class="mt-3">
                                    <p><strong>{{ __('Current Featured Images') }}:</strong></p>
                                    <div class="row">
                                        @foreach ($article->media as $image)
                                            <div class="col-md-3 mb-3 position-relative">
                                                <img src="{{ $image->getUrl() }}" class="img-fluid rounded shadow-sm"
                                                    style="height: 150px; object-fit: cover;">
                                                {{-- <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 delete-media-btn"
                                                        data-media-id="{{ $image->id }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button> --}}
                                                <x-form.action-delete route="dashboard.articles.delete-media"
                                                    :parameters="['article' => $article, 'media' => $image->id]" :confirm="[
                                                        'title' => __('Delete Image?'),
                                                        'text' => __('This action cannot be undone!'),
                                                        'icon' => 'error',
                                                        'confirmButtonText' => __('Delete Now'),
                                                    ]" icon="fa fa-trash"
                                                    class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1"
                                                    title="{{ __('Delete this image') }}" />
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    @push('scripts')
        <script src="{{ asset('dashboard/js/article-tag.js') }}"></script>
    @endpush

@endsection
