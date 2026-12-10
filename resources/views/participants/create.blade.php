@extends('layouts.app')

@section('title', 'Tambah Peserta - KursusKu')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <span class="pink-label">🌸 KELOLA PESERTA</span>
        <h2 class="fw-bold mt-2">Tambah Peserta</h2>
        <p class="text-muted">Masukkan informasi peserta baru.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('participants.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Peserta</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name') }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email') }}" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="{{ old('phone') }}">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Peserta</label>
                    <input type="file" name="photo"
                           class="form-control"
                           accept="image/*">
                    @error('photo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Peserta
                </button>

                <a href="{{ route('participants.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>

</div>
@endsection