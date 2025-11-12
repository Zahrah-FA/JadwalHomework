@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Tugas</h3>

    <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $tugas->judul }}" required>
        </div>

        <div class="mb-3">
            <label for="mata_kuliah_id" class="form-label">Mata Kuliah</label>
            <select name="mata_kuliah_id" class="form-control" required>
                @foreach ($matakuliah as $mk)
                    <option value="{{ $mk->id }}" {{ $tugas->mata_kuliah_id == $mk->id ? 'selected' : '' }}>
                        {{ $mk->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $tugas->deskripsi }}</textarea>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label for="due_date" class="form-label">Tanggal Deadline</label>
                <input type="date" name="due_date" class="form-control" value="{{ \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d') }}">
            </div>
            <div class="col">
                <label for="due_time" class="form-label">Waktu Deadline</label>
                <input type="time" name="due_time" class="form-control" value="{{ \Carbon\Carbon::parse($tugas->deadline)->format('H:i') }}">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('tugas') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
