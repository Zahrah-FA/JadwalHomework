@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4">Profile</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
            <div class="text-center mb-4">
                {{-- Placeholder untuk Profile Picture --}}
                <div class="rounded-circle bg-light d-inline-block" style="width:100px; height:100px; line-height:100px;">
                    {{ substr($user->username, 0, 1) }}
                </div>
                <h5 class="mt-2">{{ $user->username }}</h5>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                @error('username')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nim</label>
                <input type="text" name="nim" class="form-control" value="{{ old('nim', $user->nim) }}">
                @error('nim')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary" style="background-color:#000; border:none;">Save Change</button>
            </div>
        </div>
    </form>

    <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
        <h5 class="fw-bold">Schedule settings</h5>
        <a href="{{ route('profile.settings') }}" class="btn btn-link text-decoration-none text-start text-dark">
            Manage study days and reminders
        </a>
    </div>

    <div class="card shadow-sm border-0 p-4 mb-4" style="background-color:#c9d9ff; border-radius:20px;">
        <h5 class="fw-bold">Notification</h5>
        <a href="{{ route('profile.settings') }}" class="btn btn-link text-decoration-none text-start text-dark">
            Manage notifications and reminders
        </a>
    </div>

    <div class="row text-center mt-4">
        <div class="col-6 col-md-4 mb-3">
            <div class="card p-3 bg-light">
                <p class="mb-0 text-muted">Total Tugas</p>
                <h4 class="fw-bold">{{ $tugasSelesai + $tugasTersisa }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-4 mb-3">
            <div class="card p-3 bg-success-subtle">
                <p class="mb-0 text-muted">Selesai</p>
                <h4 class="fw-bold text-success">{{ $tugasSelesai }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-4 mb-3">
            <div class="card p-3 bg-danger-subtle">
                <p class="mb-0 text-muted">Tersisa</p>
                <h4 class="fw-bold text-danger">{{ $tugasTersisa }}</h4>
            </div>
        </div>
    </div>
</div>
@endsection