@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4">Add New Assignment</h4>

    <div class="card shadow-sm border-0 p-4" style="background-color:#c9d9ff; border-radius:20px;">
        <form method="POST" action="{{ route('tugas.store') }}">
            @csrf
            
            <div class="mb-3">
                <label for="judul" class="form-label fw-bold">Assignment Title</label>
                <input type="text" class="form-control" id="judul" name="judul" required style="border-radius:10px;">
                @error('judul')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="subject_name" class="form-label fw-bold">Subject Name (For Dashboard Display)</label>
                <input type="text" class="form-control" id="subject_name" name="subject_name" required style="border-radius:10px;">
                @error('subject_name')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label fw-bold">Description</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" style="border-radius:10px;"></textarea>
                @error('deskripsi')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- Optional: Keep the mata_kuliah_id dropdown for proper foreign key linking --}}
            <div class="mb-3">
                <label for="mata_kuliah_id" class="form-label fw-bold">Link to Subject ID</label>
                <select class="form-select" id="mata_kuliah_id" name="mata_kuliah_id" required style="border-radius:10px;">
                    <option value="">Select Subject</option>
                    @foreach ($matakuliah as $mk)
                        <option value="{{ $mk->id }}">{{ $mk->nama ?? 'ID: ' . $mk->id }}</option>
                    @endforeach
                </select>
                <small class="text-muted">This links the task internally; the name above is for display.</small>
                @error('mata_kuliah_id')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="due_date" class="form-label fw-bold">Due Date</label>
                    <input type="date" class="form-control" id="due_date" name="due_date" required style="border-radius:10px;">
                    @error('due_date')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="due_time" class="form-label fw-bold">Due Time</label>
                    <input type="time" class="form-control" id="due_time" name="due_time" required value="23:00" style="border-radius:10px;">
                    @error('due_time')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </div>

            <button type="submit" class="btn btn-dark mt-3" style="border-radius:10px;">Add Assignment</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3 ms-2" style="border-radius:10px;">Cancel</a>
        </form>
    </div>
</div>
@endsection