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
    <h4 class="mb-4">Schedule & Notification Settings</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="btn-group mb-4" role="group">
        {{-- Tombol Setting mengarah ke diri sendiri --}}
        <a href="{{ route('profile.settings') }}" class="btn btn-primary">Setting</a>
        <a href="{{ route('profile.notification.history') }}" class="btn btn-outline-primary">History</a>
    </div>

    <form method="POST" action="{{ route('profile.settings.update') }}">
        @csrf

        <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
            <h5 class="fw-bold mb-3">Schedule Settings</h5>
            
            <h6 class="mb-3">Study day</h6>
            @php
                $studyDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            @endphp
            @foreach ($studyDays as $day)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ ucfirst($day) }}</span>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="study_day_{{ $day }}" 
                               value="1" {{ $settings['study_day_'.$day] ?? false ? 'checked' : '' }}>
                    </div>
                </div>
            @endforeach
            
            <hr class="my-3">

            <h6 class="mb-3">Reminder Settings</h6>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>deadline reminder</span>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="deadline_reminder" 
                           value="1" {{ $settings['deadline_reminder'] ?? false ? 'checked' : '' }}>
                </div>
            </div>
            
            <div class="ms-3 mb-2" style="font-size: 0.9rem;">
                <label for="remind_before_deadline" class="form-label">remind before the deadline (in hours)</label>
                <input type="number" name="remind_before_deadline" class="form-control form-control-sm" 
                       value="{{ $settings['remind_before_deadline'] ?? 1 }}" style="width: 80px;">
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>Morning Reminder</span>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="morning_reminder" 
                           value="1" {{ $settings['morning_reminder'] ?? false ? 'checked' : '' }}>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span>Night Reminder</span>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="night_reminder" 
                           value="1" {{ $settings['night_reminder'] ?? false ? 'checked' : '' }}>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
            <h5 class="fw-bold mb-3">Notification Channel</h5>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span>push notification</span>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">receive notifications in the browser</p>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="push_notification" 
                           value="1" {{ $settings['push_notification'] ?? false ? 'checked' : '' }}>
                </div>
            </div>

            <hr class="my-2">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span>Email notification</span>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">receive emails for important updates</p>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="email_notification" 
                           value="1" {{ $settings['email_notification'] ?? false ? 'checked' : '' }}>
                </div>
            </div>

            <hr class="my-2">
            
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span>ring</span>
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">play sound for notification</p>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="ring_sound" 
                           value="1" {{ $settings['ring_sound'] ?? false ? 'checked' : '' }}>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-end">
            <a href="{{ route('profile') }}" class="btn btn-secondary me-2">Cancel</a>
            <button type="submit" class="btn btn-primary" style="background-color:#000; border:none;">Save Change</button>
        </div>
    </form>
</div>
@endsection