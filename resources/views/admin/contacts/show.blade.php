{{-- resources/views/dashboard/contacts/show.blade.php --}}
@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Contact Messages'), 'url' => route('dashboard.contacts.index')],
        ['label' => __('Message Details')],
    ]" :pageName="__('Message Details')" :pageDsecript="__('View contact message')" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ __('Contact Message') }}</h5>
                        <a href="{{ route('dashboard.contacts.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fa fa-arrow-left"></i> {{ __('Back to List') }}
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>{{ __('Name') }}:</strong> {{ $contact->name }}</p>
                                <p><strong>{{ __('Email') }}:</strong> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
                                <p><strong>{{ __('Subject') }}:</strong> {{ $contact->subject ?? '-' }}</p>
                                <p><strong>{{ __('Received At') }}:</strong> {{ $contact->created_at->format('d M Y - H:i') }}</p>
                                <p><strong>{{ __('Status') }}:</strong>
                                    <span class="badge {{ $contact->is_read ? 'badge-success' : 'badge-warning' }}">
                                        {{ $contact->is_read ? __('Read') : __('Unread') }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="mt-4">
                            <h6 class="font-semibold">{{ __('Message') }}:</h6>
                            <div class="bg-gray-50 dark:bg-slate-800 p-4 rounded-md">
                                <p class="text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $contact->message }}</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            @if(!$contact->is_read)
                                <form action="{{ route('dashboard.contacts.read', $contact) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-info btn-sm">{{ __('Mark as Read') }}</button>
                                </form>
                            @endif

                            <form action="{{ route('dashboard.contacts.destroy', $contact) }}" method="POST" style="display:inline;" class="ms-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('Are you sure you want to delete this message?') }}')">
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
