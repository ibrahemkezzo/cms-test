{{-- resources/views/components/table/action-delete.blade.php --}}

@props([
    'route'          => '',
    'parameters'     => [], // Array of parameters for route(), e.g., ['article' => $articleId, 'media' => $mediaId]
    'confirm'        => [], // Customizable confirm options
    'icon'           => 'fa fa-trash',
    'class'          => 'text-danger',
    'title'          => null,
])

@php
    // Generate unique key for form and JS (using hash of parameters for uniqueness)
    $key = md5(json_encode($parameters));

    // Default confirm options
    $defaultConfirm = [
        'title'            => __('Are you sure?'),
        'text'             => __('You will not be able to recover this item!'),
        'itemName'         => 'record', // Can be overridden
        'icon'             => 'warning',
        'confirmButtonText'=> __('Yes, delete it!'),
        'cancelButtonText'=> __('Cancel'),
        'confirmButtonColor'=> '#d33',
        'cancelButtonColor' => '#3085d6',
    ];

    // Merge provided confirm with defaults
    $config = array_merge($defaultConfirm, $confirm);

    // Safe JSON encode for JS
    $configJson = json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
@endphp

<a href="javascript:void(0)"
   class="{{ $class }}"
   onclick="showDeleteConfirm('{{ $key }}', {{ $configJson }})"
   title="{{ $title ?? __('Delete') }}">
   @if ($icon !== '')
       <i class="{{ $icon }}"></i>
   @endif
</a>

<form id="delete-form-{{ $key }}"
      action="{{ route($route, $parameters) }}"
      method="POST"
      style="display: none;">
    @csrf
    @method('DELETE')
</form>
