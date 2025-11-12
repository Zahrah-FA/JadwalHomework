@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Tambah Tugas Baru</h3>

    <form action="{{ route('tugas.store') }}" method="POST">
        @csrf

        <!-- Judul -->
        <div class="mb-3">
            <label class="form-label">Judul Tugas</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <!-- Deskripsi -->
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        <!-- Mata Kuliah -->
        <div class="mb-3">
            <label class="form-label">Pilih Mata Kuliah</label>
            <select name="mata_kuliah_id" class="form-select" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach($matakuliah as $mk)
                    <option value="{{ $mk->id }}">{{ $mk->nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- Deadline -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Deadline</label>
                <input type="date" name="due_date" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Waktu Deadline</label>
                <input type="time" name="due_time" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">Simpan Tugas</button>
    </form>
</div>
@endsection
