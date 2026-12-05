@extends('layouts.app')

@section('title', __('messages.my_notifications'))

@section('content')

<div class="container-fluid py-4">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ __('messages.my_notifications') }}</h2>
            <p class="text-muted mb-0">
                {{ __('messages.notification_description') }}
            </p>
        </div>

        <a href="{{ route('farmer.dashboard') }}"
           class="btn back-to-dashboard">
            <i class="bi bi-arrow-left me-1"></i>
            {{ __('messages.back_to_dashboard') }}
        </a>
    </div>

    {{-- Notification Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">
                        {{ __('messages.total_notifications') }}
                    </p>
                    <h3 class="fw-bold mb-0">
                        {{ $notifications->total() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">
                        {{ __('messages.unread_notifications') }}
                    </p>
                    <h3 class="fw-bold text-primary mb-0">
                        {{ auth()->user()->unreadNotifications()->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifications List --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">

            <h5 class="fw-bold mb-0">
                {{ __('messages.notification_history') }}
            </h5>

            @if(auth()->user()->unreadNotifications()->exists())
                <form method="POST"
                      action="{{ route('farmer.notifications.markAllAsRead') }}">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-check-all"></i>
                        Mark All as Read
                    </button>
                </form>
            @endif

        </div>

        <div class="card-body">

            @forelse($notifications as $notification)

                @php
                    $data = $notification->data;

                    $isUnread = $notification->read_at === null;

                    $notificationType = $data['type'] ?? '';

                    $typeLabel = match($notificationType) {
                        'announcement_published' => __('messages.announcement'),
                        'assistance_request_status_updated' => __('messages.assistance_request'),
                        'agricultural_service_request_status_updated' => 'Service Request',
                        default => __('messages.notification'),
                    };

                    $typeClass = match($notificationType) {
                        'announcement_published' => 'info',
                        'assistance_request_status_updated' => 'success',
                        'agricultural_service_request_status_updated' => 'primary',
                        default => 'secondary',
                    };

                    $statusLabel = null;

                    if (!empty($data['status'])) {
                        $statusTranslation = __('messages.' . $data['status']);

                        $statusLabel = $statusTranslation !== 'messages.' . $data['status']
                            ? $statusTranslation
                            : ucfirst(str_replace('_', ' ', $data['status']));
                    }
                @endphp

                {{-- Notification Card --}}
                <div class="border rounded p-3 mb-3
                    {{ $isUnread ? 'bg-light border-primary' : '' }}">

                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">

                        <div class="flex-grow-1">

                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">

                                <span class="badge bg-{{ $typeClass }}">
                                    {{ $typeLabel }}
                                </span>

                                @if($isUnread)
                                    <span class="badge bg-primary">
                                        {{ __('messages.unread') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ __('messages.read') }}
                                    </span>
                                @endif

                            </div>

                            <h6 class="fw-bold mb-1">
                                {{ $data['title'] ?? ($data['request_code'] ?? __('messages.notification_update')) }}
                            </h6>

                            <p class="mb-2">
                                {{ $data['message'] ?? __('messages.new_notification') }}
                            </p>

                            @if($statusLabel)
                                <small class="text-muted">
                                    {{ __('messages.status') }}:
                                    <strong>{{ $statusLabel }}</strong>
                                </small>
                            @endif

                            <div class="mt-2">
                                <small class="text-muted">
                                    {{ $notification->created_at->format('M d, Y h:i A') }}
                                </small>
                            </div>

                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            @if(!empty($data['url']))
                                <button type="button"
                                        class="btn btn-sm standard-view-button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#notificationDetailsModal{{ $notification->id }}">
                                    <i class="bi bi-eye"></i>
                                    {{ __('messages.view') }}
                                </button>
                            @endif

                            @if($isUnread)
                                <form method="POST"
                                      action="{{ route('farmer.notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-check-circle"></i>
                                        {{ __('messages.mark_as_read') }}
                                    </button>
                                </form>
                            @endif

                        </div>

                    </div>
                </div>

                {{-- Notification Details Modal --}}
                @if(!empty($data['url']))
                    <div class="modal fade"
                         id="notificationDetailsModal{{ $notification->id }}"
                         tabindex="-1"
                         aria-labelledby="notificationDetailsLabel{{ $notification->id }}"
                         aria-hidden="true">

                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

                            <div class="modal-content">

                                <div class="modal-header">
                                    <div>
                                        <h5 class="modal-title fw-bold"
                                            id="notificationDetailsLabel{{ $notification->id }}">
                                            {{ __('messages.notification_update') }}
                                        </h5>

                                        <small class="text-muted">
                                            {{ $typeLabel }}
                                        </small>
                                    </div>

                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Close">
                                    </button>
                                </div>

                                <div class="modal-body">

                                    {{-- Notification Type --}}
                                    <div class="mb-3">
                                        <label class="text-muted small">
                                            Notification Type
                                        </label>

                                        <div>
                                            <span class="badge bg-{{ $typeClass }}">
                                                {{ $typeLabel }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Notification Title --}}
                                    <div class="mb-3">
                                        <label class="text-muted small">
                                            Title
                                        </label>

                                        <div class="fw-semibold">
                                            {{ $data['title'] ?? ($data['request_code'] ?? __('messages.notification_update')) }}
                                        </div>
                                    </div>

                                    {{-- Assistance Request Code --}}
                                    @if(!empty($data['request_code']))
                                        <div class="mb-3">
                                            <label class="text-muted small">
                                                Request Code
                                            </label>

                                            <div class="fw-semibold">
                                                {{ $data['request_code'] }}
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Notification Message --}}
                                    <div class="mb-3">
                                        <label class="text-muted small">
                                            Message
                                        </label>

                                        <div class="border rounded bg-light p-3">
                                            {{ $data['message'] ?? __('messages.new_notification') }}
                                        </div>
                                    </div>

                                    {{-- Request Status --}}
                                    @if($statusLabel)
                                        <div class="mb-3">
                                            <label class="text-muted small">
                                                {{ __('messages.status') }}
                                            </label>

                                            <div>
                                                <span class="badge bg-{{ $typeClass }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Read Status --}}
                                    <div class="mb-3">
                                        <label class="text-muted small">
                                            Read Status
                                        </label>

                                        <div>
                                            @if($isUnread)
                                                <span class="badge bg-primary">
                                                    {{ __('messages.unread') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ __('messages.read') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Date Received --}}
                                    <div class="mb-0">
                                        <label class="text-muted small">
                                            Date Received
                                        </label>

                                        <div class="fw-semibold">
                                            {{ $notification->created_at->format('F d, Y h:i A') }}
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                        Close
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                @endif

            @empty

                <div class="text-center py-5">
                    <i class="bi bi-bell-slash text-muted"
                       style="font-size: 3rem;"></i>

                    <h5 class="fw-bold mt-3">
                        {{ __('messages.no_notifications') }}
                    </h5>

                    <p class="text-muted mb-0">
                        {{ __('messages.no_notifications_description') }}
                    </p>
                </div>

            @endforelse

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $notifications->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
