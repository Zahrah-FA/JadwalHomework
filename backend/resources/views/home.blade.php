@extends('layouts.public')

@section('title', 'Home')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Welcome, {{ Auth::check() ? Auth::user()->name : 'Guest' }} 👋</h2>
            <!-- <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to Dashboard</a> -->
        </div>

        {{-- Flash message --}}
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        {{-- Overview cards --}}
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Tasks</h5>
                        <p class="display-6 fw-bold text-primary">{{ $totalTugas ?? 0 }}</p>
                        <a href="{{ route('tugas') }}" class="btn btn-outline-primary btn-sm">View Tasks</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Courses</h5>
                        <p class="display-6 fw-bold text-success">{{ $totalMataKuliah ?? 0 }}</p>
                        <a href="{{ route('matakuliah') }}" class="btn btn-outline-success btn-sm">View Courses</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title">Upcoming Deadlines</h5>
                        <p class="display-6 fw-bold text-danger">{{ $totalDeadline ?? 0 }}</p>
                        <a href="{{ route('deadline') }}" class="btn btn-outline-danger btn-sm">View Deadlines</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent items (optional) --}}
        <div class="mt-5">
            <h4 class="mb-3">Recent Tasks</h4>
            @if(!empty($recentTugas) && count($recentTugas) > 0)
                <ul class="list-group">
                    @foreach($recentTugas as $tugas)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $tugas->judul }}</span>
                            <span class="badge bg-secondary">{{ $tugas->deadline }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No recent tasks found.</p>
            @endif
        </div>
    </div>
@endsection