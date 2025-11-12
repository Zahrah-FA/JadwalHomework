@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Daftar Tugas</h2>
        <a href="{{ route('tugas.create') }}" class="btn btn-primary">+ Add New Assignment</a>
    </div>

    @forelse ($processedTugas as $tugas)
        <div class="tugas-card mb-4 p-4 rounded shadow-sm border border-light" style="background-color:#f8faff;">
            
            <!-- Judul -->
            <div class="mb-3 pb-2 border-bottom">
                <div class="d-flex justify-content-between align-items-start">
                    <h4 class="fw-semibold mb-0 text-dark">
                        <a href="{{ route('deadline', ['showDetail' => $tugas->id]) }}"
                        style="text-decoration:none; color:#2d3436;">
                        {{ $tugas->judul }}
                        </a>
                    </h4>
                    <span class="badge px-3 py-2"
                        style="background-color: {{ $tugas->is_completed ? '#27ae60' : '#f1c40f' }};
                               color: {{ $tugas->is_completed ? 'white' : 'black' }};
                               border-radius: 10px;">
                        {{ $tugas->is_completed ? 'Completed' : 'Due Soon' }}
                    </span>
                </div>
            </div>

            <!-- Mata Kuliah -->
            <div class="mb-3 pb-2 border-bottom">
                <strong class="text-primary">Mata Kuliah:</strong>
                <span class="text-secondary">{{ $tugas->mataKuliah->nama ?? 'Tanpa Mata Kuliah' }}</span>
            </div>

            <!-- Deskripsi -->
            <div class="mb-3 pb-2 border-bottom">
                <strong class="text-primary">Deskripsi:</strong><br>
                <span style="color:#2c3e50;">{{ $tugas->deskripsi ?: 'Tidak ada deskripsi' }}</span>
            </div>

            <!-- Deadline -->
            <div class="mb-3 pb-2 border-bottom">
                <strong class="text-primary">Deadline:</strong>
                <span style="color:#8e44ad;">
                    {{ \Carbon\Carbon::parse($tugas->deadline)->format('d M Y - H:i') }}
                </span>
            </div>

            <!-- Tombol aksi -->
            <div class="mt-3">
                <a href="{{ route('tugas.edit', $tugas->id) }}" class="btn btn-warning btn-sm me-2">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus tugas ini?')">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="alert alert-secondary text-center mt-5">
            Tidak ada tugas yang tersedia saat ini. 🎉
        </div>
    @endforelse
</div>

<style>
    .tugas-card {
        transition: all 0.2s ease-in-out;
    }

    .tugas-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .border-bottom {
        border-bottom: 1px solid #e0e0e0;
    }

    .text-primary {
        color: #4a6cf7 !important;
    }

    .text-secondary {
        color: #5d6d7e !important;
    }

    .text-dark {
        color: #2d3436 !important;
    }

    .btn-sm {
        padding: 5px 10px;
        border-radius: 8px;
    }

    .container {
        max-width: 800px;
    }
</style>
@endsection