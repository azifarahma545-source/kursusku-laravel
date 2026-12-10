@extends('layouts.app')

@section('title', 'Edit Kursus - KursusKu')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <span class="pink-label">🌸 KELOLA KURSUS</span>
                <h1 class="page-heading mt-2">Edit Kursus</h1>
                <p class="text-muted">Perbarui informasi dan media kursus.</p>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    <form method="POST"
                          action="{{ route('courses.update', $course) }}"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Kursus</label>
                            <input type="text" name="code" id="code"
                                class="form-control @error('code') is-invalid @enderror"
                                value="{{ old('code', $course->code) }}">
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kursus</label>
                            <input type="text" name="name" id="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $course->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror">{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="fee" class="form-label">Biaya Kursus</label>
                            <input type="number" name="fee" id="fee"
                                class="form-control @error('fee') is-invalid @enderror"
                                value="{{ old('fee', $course->fee) }}">
                            @error('fee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quota" class="form-label">Kuota Peserta</label>
                            <input type="number" name="quota" id="quota"
                                class="form-control @error('quota') is-invalid @enderror"
                                value="{{ old('quota', $course->quota) }}">
                            @error('quota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" id="start_date"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label">Status Kursus</label>
                            <select name="status" id="status"
                                class="form-select @error('status') is-invalid @enderror">
                                <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="open" {{ old('status', $course->status) == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="closed" {{ old('status', $course->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        <h2 class="h5 mb-3">Media Kursus</h2>

                        <div class="mb-3">
                            <label class="form-label" for="cover">Cover Kursus</label>

                            @if($course->cover)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $course->cover) }}"
                                         alt="Cover kursus"
                                         style="max-width: 200px; border-radius: 10px;">
                                </div>
                            @endif

                            <input type="file" name="cover" id="cover"
                                class="form-control @error('cover') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">JPG, PNG, WEBP. Maksimal 4 MB.</small>
                            @error('cover')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="icon">Ikon Kursus</label>

                            @if($course->icon)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $course->icon) }}"
                                         alt="Ikon kursus"
                                         style="width: 70px; height: 70px; object-fit: contain;">
                                </div>
                            @endif

                            <input type="file" name="icon" id="icon"
                                class="form-control @error('icon') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">JPG, PNG, WEBP. Maksimal 2 MB.</small>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="video">Video Materi Kursus</label>

                            @if($course->video)
                                <div class="mb-2">
                                    <video controls style="max-width: 100%; height: auto;">
                                        <source src="{{ asset('storage/' . $course->video) }}">
                                        Browser tidak mendukung video.
                                    </video>
                                </div>
                            @endif

                            <input type="file" name="video" id="video"
                                class="form-control @error('video') is-invalid @enderror"
                                accept="video/mp4,video/quicktime,video/x-msvideo,video/webm">
                            <small class="text-muted">MP4, MOV, AVI, WEBM. Maksimal 50 MB.</small>
                            @error('video')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection