<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            ♡ KursusKu
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Buka menu navigasi"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link" href="{{ route('home') }}">Beranda</a>

                <a class="nav-link" href="{{ route('home') }}#keunggulan">Keunggulan</a>

                <a class="nav-link" href="{{ route('home') }}#kursus">Kursus</a>

                <a class="nav-link" href="{{ route('home') }}#cara-daftar">Cara Daftar</a>

                <a class="nav-link" href="{{ route('enrollments.create') }}">Pendaftaran</a>

                @auth
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                @endauth

                <a class="nav-link" href="{{ route('profile') }}">Profil</a>

                @guest
                    <a class="btn btn-outline-pink ms-lg-2 mt-2 mt-lg-0"
                       href="{{ route('login') }}">
                        Masuk
                    </a>
                @else
                    <form action="{{ route('logout') }}" method="POST"
                          class="ms-lg-2 mt-2 mt-lg-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-pink">
                            Keluar
                        </button>
                    </form>
                @endguest

                <a class="btn btn-pink ms-lg-2 mt-2 mt-lg-0"
                   href="{{ route('enrollments.create') }}">
                    Daftar Sekarang ♡
                </a>
            </div>
        </div>
    </div>
</nav>