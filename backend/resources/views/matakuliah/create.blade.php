@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4">Add New Mata Kuliah</h4>

    <div class="card shadow-sm border-0 p-4" style="background-color:#c9d9ff; border-radius:20px;">
        <form method="POST" action="{{ route('matakuliah.store') }}">
            @csrf
            
            <div class="mb-3">
                <label for="nama" class="form-label fw-bold">Nama Mata Kuliah</label>
                <input type="text" class="form-control" id="nama" name="nama" required style="border-radius:10px;">
                @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode" class="form-label fw-bold">Kode Mata Kuliah</label>
                    <input type="text" class="form-control" id="kode" name="kode" required style="border-radius:10px;">
                    @error('kode')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label for="sks" class="form-label fw-bold">SKS</label>
                    <input type="number" class="form-control" id="sks" name="sks" required min="1" max="9" style="border-radius:10px;">
                    @error('sks')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </div>

            <button type="submit" class="btn btn-dark mt-3" style="border-radius:10px;">Add Mata Kuliah</button>
            <a href="{{ route('matakuliah') }}" class="btn btn-secondary mt-3 ms-2" style="border-radius:10px;">Cancel</a>
        </form>
    </div>
</div>
@endsection