@extends('layouts.app')

@section('title', 'Tambah Kursus')

@section('content')
<div class="container py-4" style="max-width: 760px">
    <h1 class="h3 mb-3">Tambah Kursus</h1>

    <form method="POST"
          action="{{ route('courses.store') }}"
          enctype="multipart/form-data"
          class="card card-body shadow-sm">

        @csrf

        <div class="mb-3">
            <label for="code" class="form-label">Kode Kursus</label>
            <input type="text" name="code" id="code"
                class="form-control @error('code') is-invalid @enderror"
                value="{{ old('code') }}">
            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Kursus</label>
            <input type="text" name="name" id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea name="description" id="description"
                class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="fee" class="form-label">Biaya</label>
            <input type="number" name="fee" id="fee"
                class="form-control" value="{{ old('fee', 0) }}">
        </div>

        <div class="mb-3">
            <label for="quota" class="form-label">Kuota</label>
            <input type="number" name="quota" id="quota"
                class="form-control" value="{{ old('quota', 20) }}">
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Tanggal Mulai</label>
            <input type="date" name="start_date" id="start_date"
                class="form-control" value="{{ old('start_date') }}">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="draft">Draft</option>
                <option value="open">Open</option>
                <option value="closed">Closed</option>
            </select>
        </div>

        <hr>
        <h2 class="h5 mb-3">Media Kursus</h2>

        <div class="mb-3">
            <label for="cover" class="form-label">Cover Kursus</label>
            <input type="file" name="cover" id="cover"
                class="form-control" accept="image/*">
            <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</small>
            @error('cover')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="icon" class="form-label">Ikon Kursus</label>
            <input type="file" name="icon" id="icon"
                class="form-control" accept="image/*">
            <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            @error('icon')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="video" class="form-label">Video Materi Kursus</label>
            <input type="file" name="video" id="video"
                class="form-control" accept="video/mp4,video/quicktime,video/x-msvideo,video/webm">
            <small class="text-muted">Format MP4, MOV, AVI, atau WEBM. Maksimal 50 MB.</small>
            @error('video')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Kursus
            </button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection