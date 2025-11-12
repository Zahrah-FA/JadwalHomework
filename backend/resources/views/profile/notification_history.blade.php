@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('profile') }}" 
       class="btn btn-light d-flex align-items-center mb-4" 
       style="border-radius: 10px; padding: 5px 10px; width: fit-content; border: 1px solid #ddd;">
        {{-- Asumsi Anda menggunakan Font Awesome untuk ikon panah (fas fa-arrow-left) --}}
        <i class="fas fa-arrow-left me-2 text-dark"></i> 
        <span class="text-dark fw-normal">Back to Profile</span>
    </a>
    <h4 class="mb-4">Notification History</h4>

    <div class="btn-group mb-4" role="group">
        <a href="{{ route('profile.settings') }}" class="btn btn-outline-primary">Setting</a>
        {{-- Tombol History mengarah ke diri sendiri --}}
        <a href="{{ route('profile.notification.history') }}" class="btn btn-primary">History</a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Notification history</h5>
        <button class="btn btn-sm btn-link text-dark">Mark all read</button>
    </div>

    @forelse ($notifications as $notification)
        <div class="card shadow-sm border-0 p-3 mb-3" style="background-color:#c9d9ff; border-radius:15px;">
            <div class="d-flex justify-content-between align-items-center">
                <p class="fw-bold mb-0">{{ $notification->message }}</p>
                @if ($notification->status === 'New')
                    <span class="badge bg-warning text-dark">New</span>
                @endif
            </div>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">{{ $notification->time }}</p>
        </div>
    @empty
        <p class="text-center mt-4">No notification history.</p>
    @endforelse
</div>
@endsection