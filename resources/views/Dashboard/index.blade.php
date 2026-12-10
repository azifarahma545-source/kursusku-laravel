@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="container py-5">

    {{-- Header Dashboard --}}
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard ♡</h2>
        <p class="text-muted">
            Selamat datang di halaman Dashboard KursusKu.
        </p>
    </div>

    {{-- KPI --}}
    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Kursus</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $totalCourses }}</h2>
                    <span class="small text-muted">Kursus terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Kursus Dibuka</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $openCourses }}</h2>
                    <span class="small text-muted">Kursus tersedia</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Peserta</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $totalParticipants }}</h2>
                    <span class="small text-muted">Peserta terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Pendaftaran</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $totalEnrollments }}</h2>
                    <span class="small text-muted">Data pendaftaran</span>
                </div>
            </div>
        </div>

        {{-- KPI Tambahan --}}
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Kursus Ditutup</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $closedCourses }}</h2>
                    <span class="small text-muted">Kursus berstatus closed</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Kursus Draft</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $draftCourses }}</h2>
                    <span class="small text-muted">Kursus belum dipublikasikan</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Kursus Tanpa Pendaftar</p>
                    <h2 class="fw-bold" style="color:#e94f9b;">{{ $coursesWithoutEnrollments }}</h2>
                    <span class="small text-muted">Belum memiliki pendaftaran</span>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Pendaftaran per Kursus</h5>
                    <canvas id="courseChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Tren Pendaftaran Bulanan</h5>
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu Pengguna --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Menu Pengguna ♡</h5>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('profile') }}"
                   class="btn btn-primary">
                    Profil Saya
                </a>

                <a href="{{ route('courses.index') }}"
                   class="btn btn-outline-primary">
                    ♡ KursusKu Course
                </a>

                <a href="{{ route('enrollments.index') }}"
                   class="btn btn-outline-primary">
                    Data Pendaftaran
                </a>

                <a href="{{ route('home') }}"
                   class="btn btn-outline-secondary">
                    Beranda
                </a>

                {{-- Khusus Admin --}}
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('participants.index') }}"
                       class="btn btn-outline-primary">
                        Data Peserta
                    </a>
                @endif

                {{-- Admin dan Operator --}}
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                    <a href="{{ route('audit-logs.index') }}"
                       class="btn btn-outline-primary">
                        📋 Audit Log
                    </a>
                @endif

            </div>
        </div>
    </div>

    {{-- Informasi Akun --}}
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const courseLabels = @json($courseLabels);
    const courseData = @json($courseEnrollmentData);

    const trendLabels = @json($trendLabels);
    const trendData = @json($trendData);

    // Grafik pendaftaran per kursus
    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: courseLabels,
            datasets: [{
                label: 'Jumlah Pendaftaran',
                data: courseData,
                backgroundColor: '#e94f9b',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Grafik tren pendaftaran bulanan
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Jumlah Pendaftaran',
                data: trendData,
                borderColor: '#e94f9b',
                backgroundColor: 'rgba(233, 79, 155, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

});
</script>
@endpush