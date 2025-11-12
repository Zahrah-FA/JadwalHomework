@extends('layouts.app')
@section('content')

<h2 style="margin-top:20px;">Upcoming Assignment</h2>

@forelse ($upcomingTugas as $tugas)
    @php
        $deadline = \Carbon\Carbon::parse($tugas->deadline);
        $diffInHours = now()->diffInHours($deadline, false);
        $isDueSoon = $diffInHours >= 0 && $diffInHours < 48; // Due within the next 48 hours

        $tagText = $isDueSoon ? 'Due Soon' : 'Upcoming';
        $tagColor = $isDueSoon ? 'yellow' : '#a0a0a0';
    @endphp

    <!-- ✅ Seluruh card bisa diklik -->
    <a href="{{ route('tugas') }}" class="tugas-link">
        <div class="tugas-card">
            <strong>{{ $tugas->judul }}</strong><br>
            {{ $tugas->subject_name }}<br>
            {{ $tugas->deskripsi }}<br>
            <small>Due: {{ $deadline->format('d F Y') }} - {{ $deadline->format('H:i') }}</small>

            <span class="status-tag" style="background:{{ $tagColor }}; color:{{ $isDueSoon ? 'black' : 'white' }};">
                {{ $tagText }}
            </span>
        </div>
    </a>
@empty
    <div class="tugas-empty">
        No upcoming assignments found. 🎉
    </div>
    <div class="text-end mt-3">
        <a href="{{ route('tugas') }}" class="btn btn-outline-primary btn-sm">View All Assignments</a>
    </div>
@endforelse

{{-- ✅ CSS tambahan --}}
<style>
    .tugas-link {
        text-decoration: none;
        color: inherit;
    }

    .tugas-card {
        background: #c9d5ff;
        border-radius: 15px;
        padding: 20px;
        margin-top: 15px;
        transition: 0.2s;
        position: relative;
    }

    .tugas-card:hover {
        transform: scale(1.02);
        background-color: #bcd0ff;
        cursor: pointer;
    }

    .status-tag {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 0.9em;
    }

    .tugas-empty {
        background: #f0f0f0;
        border-radius: 15px;
        padding: 20px;
        margin-top: 15px;
        text-align: center;
    }
</style>

@endsection
