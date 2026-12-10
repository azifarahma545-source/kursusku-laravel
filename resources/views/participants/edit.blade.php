@extends('layouts.app')

@section('title', 'Edit Peserta - KursusKu')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <span class="pink-label">🌸 KELOLA PESERTA</span>
        <h2 class="fw-bold mt-2">Edit Peserta</h2>
        <p class="text-muted">Perbarui informasi peserta KursusKu.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="{{ route('participants.update', $participant) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Peserta</label>
                    <input type="text" name="name"
                           class="form-control"
                           value="{{ old('name', $participant->name) }}"
                           required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control"
                           value="{{ old('email', $participant->email) }}"
                           required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone"
                           class="form-control"
                           value="{{ old('phone', $participant->phone) }}">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Peserta</label>

                    @if ($participant->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $participant->photo) }}"
                                 width="100" height="100"
                                 class="rounded-3"
                                 style="object-fit: cover;">
                        </div>
                    @endif

                    <input type="file" name="photo"
                           class="form-control"
                           accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>

                    @error('photo')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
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