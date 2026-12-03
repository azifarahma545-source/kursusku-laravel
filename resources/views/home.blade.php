@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')

{{-- NOTIFIKASI PENDAFTARAN --}}
@if (session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif

{{-- HERO --}}
<section class="hero-card mt-3">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <div class="hero-content">
                <span class="pink-label">
                    🌸 KURSUS TEKNOLOGI UNTUK MASA DEPAN
                </span>

                <h1 class="hero-title">
                    Belajar lebih seru,<br>
                    raih masa depan <span class="pink-text">cemerlang!</span>
                </h1>

                <p class="hero-description">
                    Selamat datang di KursusKu. Temukan kursus teknologi
                    yang sesuai dengan minatmu, periksa ketersediaan kursi,
                    dan daftarkan dirimu dengan mudah.
                </p>

                <a href="{{ route('public.enrollments.create') }}"
                   class="btn btn-pink mt-3">
                    Mulai Pendaftaran →
                </a>

                <div class="mt-4 text-secondary">
                    💗 Belajar • 🌷 Berkembang • ✨ Berprestasi
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <img src="{{ asset('images/hero-kursus.jpg') }}"
                 alt="Ilustrasi kelas KursusKu"
                 class="img-fluid rounded-4">
        </div>
    </div>
</section>

{{-- DASHBOARD STATISTIK --}}
<section class="py-4">
    <div class="text-center mb-4">
        <span class="pink-label">STATISTIK KURSUSKU</span>
        <h2 class="fw-bold mt-3">Ringkasan Data</h2>
        <p class="text-secondary">
            Informasi jumlah kursus dan peserta yang terdaftar.
        </p>
    </div>

    <div class="row g-3">
        <div class="col-md-3 col-6">
            <div class="feature-card text-center">
                <div class="feature-icon">📚</div>
                <h3 class="h2 fw-bold">{{ $totalCourses }}</h3>
                <p>Total Kursus</p>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="feature-card text-center">
                <div class="feature-icon">🌸</div>
                <h3 class="h2 fw-bold">{{ $openCourses }}</h3>
                <p>Kursus Open</p>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="feature-card text-center">
                <div class="feature-icon">👩‍🎓</div>
                <h3 class="h2 fw-bold">{{ $totalParticipants }}</h3>
                <p>Total Participant</p>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="feature-card text-center">
                <div class="feature-icon">📝</div>
                <h3 class="h2 fw-bold">{{ $totalEnrollments }}</h3>
                <p>Total Enrollment</p>
            </div>
        </div>
    </div>
</section>

{{-- MENU AKSES CEPAT --}}
<section class="py-5" id="akses-cepat">
    <div class="text-center mb-4">
        <span class="pink-label">MENU AKSES CEPAT</span>
        <h2 class="fw-bold mt-3">Kelola KursusKu</h2>
        <p class="text-secondary">
            Semua fitur utama dapat diakses langsung dari halaman Beranda.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-lg-3 col-md-6">
            <div class="feature-card text-center h-100">
                <div class="feature-icon">➕</div>
                <h3 class="h5 fw-bold">Tambah Kursus</h3>
                <p>Tambahkan data kursus baru ke dalam sistem.</p>
                <a href="{{ route('courses.create') }}"
                   class="btn btn-pink w-100">
                    Tambah Kursus
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="feature-card text-center h-100">
                <div class="feature-icon">📚</div>
                <h3 class="h5 fw-bold">Daftar Kursus</h3>
                <p>Lihat, cari, edit, dan kelola data kursus.</p>
                <a href="{{ route('courses.index') }}"
                   class="btn btn-pink w-100">
                    Lihat Kursus
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="feature-card text-center h-100">
                <div class="feature-icon">👩‍🎓</div>
                <h3 class="h5 fw-bold">Data Pendaftaran</h3>
                <p>Periksa daftar peserta yang sudah mendaftar.</p>
                <a href="{{ route('enrollments.index') }}"
                   class="btn btn-pink w-100">
                    Lihat Pendaftaran
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="feature-card text-center h-100">
                <div class="feature-icon">📝</div>
                <h3 class="h5 fw-bold">Pendaftaran Publik</h3>
                <p>Daftarkan diri tanpa perlu login.</p>
                <a href="{{ route('public.enrollments.create') }}"
                   class="btn btn-pink w-100">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="py-5" id="keunggulan">
    <div class="text-center mb-4">
        <span class="pink-label">KENAPA KURSUSKU?</span>
        <h2 class="fw-bold mt-3">Belajar jadi lebih mudah</h2>
        <p class="text-secondary">
            Semua yang kamu butuhkan untuk memulai perjalanan belajarmu.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">💻</div>
                <h3>Kursus Teknologi</h3>
                <p>
                    Pelajari Web Dasar, PHP Dasar, Laravel, UI/UX Design,
                    dan MySQL Dasar untuk membangun keterampilanmu.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">📝</div>
                <h3>Pendaftaran Mudah</h3>
                <p>
                    Isi nama, email, nomor HP, foto, dan pilih kursus
                    melalui formulir sederhana.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">🌸</div>
                <h3>Kursus Terbuka</h3>
                <p>
                    Pilih kursus yang masih berstatus open untuk
                    melakukan pendaftaran.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- KURSUS PILIHAN --}}
<section class="py-5" id="kursus">
    <h2 class="h3 fw-bold text-center mb-4">Kursus Pilihan</h2>

    <div class="row g-4">
        @foreach ($featured as $course)
            <div class="col-md-4">
                <article class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <small class="text-secondary">
                            {{ $course['code'] }}
                        </small>

                        <h3 class="h5 fw-bold">
                            {{ $course['name'] }}
                        </h3>

                        <p class="mb-0 text-secondary">
                            {{ $course['description'] }}
                        </p>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

{{-- CARA DAFTAR --}}
<section class="py-5" id="cara-daftar">
    <div class="text-center mb-4">
        <span class="pink-label">CARA DAFTAR</span>
        <h2 class="fw-bold mt-3">Daftar dalam 3 langkah</h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">1️⃣</div>
                <h3>Pilih Kursus</h3>
                <p>Buka halaman pendaftaran dan pilih kursus.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">2️⃣</div>
                <h3>Isi Data Diri</h3>
                <p>Masukkan nama, email, nomor HP, dan foto.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card">
                <div class="feature-icon">3️⃣</div>
                <h3>Kirim Pendaftaran</h3>
                <p>Kirim formulir dan tunggu konfirmasi berhasil.</p>
            </div>
        </div>
    </div>
</section>

@endsection