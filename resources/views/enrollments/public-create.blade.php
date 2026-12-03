@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')
<div class="container py-5" style="max-width: 760px">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h1 class="h3 mb-2">Pendaftaran Kursus</h1>

            <p class="text-muted mb-4">
                Silakan lengkapi data diri dan pilih kursus yang ingin diikuti.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Pendaftaran belum berhasil.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                action="{{ route('public.enrollments.store') }}"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="contoh@email.com">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">
                        Nomor HP
                    </label>

                    <input type="text"
                        name="phone"
                        id="phone"
                        value="{{ old('phone') }}"
                        class="form-control @error('phone') is-invalid @enderror"
                        placeholder="Masukkan nomor HP">

                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="course_id" class="form-label">
                        Pilih Kursus
                    </label>

                    <select name="course_id"
                        id="course_id"
                        class="form-select @error('course_id') is-invalid @enderror">

                        <option value="">-- Pilih Kursus --</option>

                        @forelse ($courses as $course)
                            <option value="{{ $course->id }}"
                                @selected(old('course_id') == $course->id)>
                                {{ $course->name }} - {{ $course->code }}
                            </option>
                        @empty
                            <option value="" disabled>
                                Belum ada kursus yang dibuka
                            </option>
                        @endforelse

                    </select>

                    @error('course_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="photo" class="form-label">
                        Foto Peserta
                    </label>

                    <input type="file"
                        name="photo"
                        id="photo"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="form-control @error('photo') is-invalid @enderror">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"
                        @disabled($courses->isEmpty())>
                        Daftar Sekarang
                    </button>

                    <a href="{{ route('home') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection