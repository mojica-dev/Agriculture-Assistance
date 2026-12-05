@extends('layouts.app')

@section('title', __('messages.public_announcements'))

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">{{ __('messages.public_announcements') }}</h2>
        <p class="text-muted mb-0">
            {{ __('messages.public_announcements_description') }}
        </p>
    </div>

    @forelse ($announcements as $announcement)
        <div class="card shadow-sm mb-3">
            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">
                            {{ $announcement->title }}
                        </h4>

                        <small class="text-muted">
                            {{ __('messages.published') }}:
                            {{ $announcement->published_at->format('F d, Y h:i A') }}
                        </small>
                    </div>

                    <span class="badge bg-success">
                        {{ __('messages.published') }}
                    </span>
                </div>

                @if ($announcement->image_path)
                    <div class="mb-3">
                        <img
                            src="{{ asset('storage/' . $announcement->image_path) }}"
                            alt="{{ __('messages.announcement_image') }}"
                            class="img-fluid rounded"
                            style="max-height: 350px;"
                        >
                    </div>
                @endif

                <div>
                    <p class="text-muted mb-0" style="white-space: pre-line;">{{ $announcement->content }}</p>
                </div>

            </div>
        </div>
    @empty
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold">{{ __('messages.no_announcements') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('messages.no_announcements_description') }}
                </p>
            </div>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $announcements->links() }}
    </div>

</div>
@endsection
