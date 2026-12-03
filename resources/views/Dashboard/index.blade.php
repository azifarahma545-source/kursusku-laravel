@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Dashboard ♡</h2>
        <p class="text-muted">
            Selamat datang di halaman Dashboard KursusKu.
        </p>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Kursus</p>
                    <h2 class="fw-bold" style="color: #e94f9b;">
                        {{ $totalCourses }}
                    </h2>
                    <span class="small text-muted">Kursus terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Kursus Dibuka</p>
                    <h2 class="fw-bold" style="color: #e94f9b;">
                        {{ $openCourses }}
                    </h2>
                    <span class="small text-muted">Kursus tersedia</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Peserta</p>
                    <h2 class="fw-bold" style="color: #e94f9b;">
                        {{ $totalParticipants }}
                    </h2>
                    <span class="small text-muted">Peserta terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Pendaftaran</p>
                    <h2 class="fw-bold" style="color: #e94f9b;">
                        {{ $totalEnrollments }}
                    </h2>
                    <span class="small text-muted">Data pendaftaran</span>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Menu Pengguna</h5>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('profile') }}" class="btn btn-primary">
                    Profile Saya
                </a>

                <a href="{{ route('courses.index') }}"
                   class="btn btn-outline-primary">
                    Daftar Kursus
                </a>

                <a href="{{ route('enrollments.index') }}"
                   class="btn btn-outline-primary">
                    Data Pendaftaran
                </a>

                <a href="{{ route('home') }}"
                   class="btn btn-outline-secondary">
                    Beranda
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold">Informasi Akun</h5>
            <p class="text-muted mb-1">
                Dashboard ini digunakan untuk melihat ringkasan aktivitas KursusKu.
            </p>
            <p class="mb-0">
                Status login:
                <span class="badge bg-success">Aktif</span>
            </p>
        </div>
    </div>

</div>
@endsection