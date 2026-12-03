@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Profil Saya</h2>
            <p class="text-muted mb-0">
                Ringkasan akun dan pintasan ke fitur KursusKu.
            </p>
        </div>

        @guest
            <a href="{{ route('login') }}" class="btn btn-primary px-4">
                Masuk
            </a>
        @else
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger px-4">
                    Keluar
                </button>
            </form>
        @endguest
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">

                    <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                         style="width:100px;height:100px;background:#ffe0ef;color:#c72d7b;font-size:38px;font-weight:bold;">
                        @auth
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        @else
                            ♡
                        @endauth
                    </div>

                    @auth
                        <h4 class="fw-bold">{{ Auth::user()->name }}</h4>
                        <p class="text-muted mb-2">{{ Auth::user()->email }}</p>
                        <span class="badge rounded-pill text-bg-light">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    @else
                        <h4 class="fw-bold">Selamat Datang!</h4>
                        <p class="text-muted">
                            Silakan masuk untuk mengakses akun KursusKu.
                        </p>
                    @endauth

                    <hr>

                    <p class="text-muted small mb-0">
                        Belajar, daftar, dan kelola kursus dalam satu tempat.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Data Akun</h5>

                    @auth
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Nama Lengkap</div>
                            <div class="col-sm-8 fw-semibold">{{ Auth::user()->name }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Username</div>
                            <div class="col-sm-8 fw-semibold">
                                {{ \Illuminate\Support\Str::before(Auth::user()->email, '@') }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Email</div>
                            <div class="col-sm-8 fw-semibold">{{ Auth::user()->email }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Peran</div>
                            <div class="col-sm-8 fw-semibold">{{ ucfirst(Auth::user()->role) }}</div>
                        </div>

                        <div class="row">
                            <div class="col-sm-4 text-muted">Bergabung</div>
                            <div class="col-sm-8 fw-semibold">
                                {{ Auth::user()->created_at?->format('d F Y') ?? '-' }}
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">
                            Informasi akun akan ditampilkan setelah kamu masuk.
                        </p>
                    @endauth
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Ringkasan KursusKu</h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 text-center"
                                 style="background:#fff0f7;">
                                <h3 class="fw-bold mb-1">{{ $totalCourses }}</h3>
                                <span class="text-muted">Kursus</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-3 rounded-3 text-center"
                                 style="background:#fff0f7;">
                                <h3 class="fw-bold mb-1">{{ $totalParticipants }}</h3>
                                <span class="text-muted">Peserta</span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-3 rounded-3 text-center"
                                 style="background:#fff0f7;">
                                <h3 class="fw-bold mb-1">{{ $totalEnrollments }}</h3>
                                <span class="text-muted">Pendaftaran</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('courses.index') }}"
                           class="btn btn-outline-primary">
                            Kelola Kursus
                        </a>

                        <a href="{{ route('enrollments.index') }}"
                           class="btn btn-outline-primary">
                            Lihat Pendaftaran
                        </a>

                        <a href="{{ route('home') }}"
                           class="btn btn-light">
                            Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection