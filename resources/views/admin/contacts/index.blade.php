{{-- resources/views/dashboard/contacts/index.blade.php --}}
@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[
        ['label' => __('Dashboard'), 'url' => route('dashboard.index')],
        ['label' => __('Contact Messages'), 'url' => route('dashboard.contacts.index')],
    ]" :pageName="__('Contact Messages')" :pageDsecript="__('Manage incoming messages')" />
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">{{ __('Total Messages') }} ({{ $contacts->total() }})</h5>
                    </div>

                    <div class="card-header">
                        <form method="GET" action="{{ route('dashboard.contacts.index') }}" class="d-flex gap-2 flex-wrap">
                            <select name="read_status" class="form-select" style="width: 180px;">
                                <option value="">{{ __('All') }}</option>
                                <option value="read" {{ request('read_status') == 'read' ? 'selected' : '' }}>
                                    {{ __('Read') }}</option>
                                <option value="unread" {{ request('read_status') == 'unread' ? 'selected' : '' }}>
                                    {{ __('Unread') }}</option>
                            </select>

                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa fa-filter"></i> {{ __('Filter') }}
                            </button>

                            @if (request()->has('read_status'))
                                <a href="{{ route('dashboard.contacts.index') }}" class="btn btn-outline-dark">
                                    {{ __('Clear') }}
                                </a>
                            @endif
                        </form>

                        <select onchange="window.location.href=this.value" class="form-select" style="width: auto;">
                            @foreach ([10, 25, 50, 100] as $num)
                                <option
                                    value="{{ route('dashboard.contacts.index', array_merge(request()->query(), ['per_page' => $num])) }}"
                                    {{ request('per_page', 25) == $num ? 'selected' : '' }}>{{ $num }}</option>
                            @endforeach
                            <option
                                value="{{ route('dashboard.contacts.index', array_merge(request()->query(), ['per_page' => 'all'])) }}"
                                {{ request('per_page') == 'all' ? 'selected' : '' }}>{{ __('All') }}</option>
                        </select>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Subject') }}</th>
                                        <th>{{ __('Message') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($contacts as $contact)
                                        <tr>
                                            <td>{{ $contact->name }}</td>
                                            <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                                            <td>{{ $contact->subject ?? '-' }}</td>
                                            <td>{{ Str::limit($contact->message, 60) }}</td>
                                            <td>
                                                <span
                                                    class="badge {{ $contact->is_read ? 'badge-success' : 'badge-warning' }}">
                                                    {{ $contact->is_read ? __('Read') : __('Unread') }}
                                                </span>
                                            </td>
                                            <td>{{ $contact->created_at->format('Y-m-d H:i') }}</td>
                                            <td class="align-middle">
                                                <div class="d-flex flex-wrap gap-2 justify-content-center">
                                                    {{-- زر تحديد كقروء --}}
                                                    @if (!$contact->is_read)
                                                        @can('mark-contact-as-reviewed')
                                                            <form action="{{ route('dashboard.contacts.read', $contact) }}"
                                                                method="POST" class="m-0">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-sm btn-outline-info btn-action"
                                                                    title="{{ __('Mark as Read') }}">
                                                                    <i class="fa fa-envelope-open"></i>
                                                                    <span
                                                                        class="d-none d-md-inline ms-1">{{ __('Read') }}</span>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    @else
                                                        {{-- حالة اختيارية: علامة صح إذا كانت الرسالة مقروءة بالفعل --}}
                                                        <span class="btn btn-sm btn-light btn-action disabled text-success"
                                                            title="{{ __('Already Read') }}">
                                                            <i class="fa fa-check-double"></i>
                                                        </span>
                                                    @endif
                                                    @can('view-contact-messages')
                                                        {{-- زر العرض (Show Message) --}}
                                                        <a href="{{ route('dashboard.contacts.show', $contact) }}"
                                                            class="btn btn-sm btn-outline-info btn-action"
                                                            title="{{ __('View Message') }}">
                                                            <i class="fa fa-eye"></i>
                                                            <span class="d-none d-md-inline ms-1">{{ __('View') }}</span>
                                                        </a>
                                                    @endcan
                                                    {{-- زر الحذف --}}
                                                    @can('delete-contact-messages')
                                                        <form action="{{ route('dashboard.contacts.destroy', $contact) }}"
                                                            method="POST" class="m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-danger btn-action"
                                                                onclick="return confirm('{{ __('Are you sure?') }}')"
                                                                title="{{ __('Delete') }}">
                                                                <i class="fa fa-trash"></i>
                                                                <span
                                                                    class="d-none d-md-inline ms-1">{{ __('Delete') }}</span>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">{{ __('No messages found') }}</td>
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

    {{ $contacts->appends(request()->query())->links() }}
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
