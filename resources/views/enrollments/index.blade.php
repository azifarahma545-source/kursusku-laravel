@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Laporan Pendaftaran</h1>
            <p class="text-muted mb-0">
                Daftar peserta yang telah terdaftar pada kursus.
            </p>
        </div>

        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
            + Pendaftaran Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Nama Kursus</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if ($enrollment->participant->photo &&
                                    \Illuminate\Support\Facades\Storage::disk('public')->exists($enrollment->participant->photo))
                                    <img
                                        src="{{ asset('storage/' . $enrollment->participant->photo) }}"
                                        alt="Foto peserta"
                                        width="55"
                                        height="55"
                                        class="rounded-circle"
                                        style="object-fit: cover;"
                                    >
                                @else
                                    <img
                                        src="https://ui-avatars.com/api/?name={{ urlencode($enrollment->participant->name) }}&background=fce7f3&color=be185d"
                                        alt="Avatar peserta"
                                        width="55"
                                        height="55"
                                        class="rounded-circle"
                                    >
                                @endif
                            </td>

                            <td>{{ $enrollment->participant->name }}</td>
                            <td>{{ $enrollment->participant->email }}</td>
                            <td>{{ $enrollment->course->name }}</td>

                            <td>
                                {{ $enrollment->course->start_date
                                    ? $enrollment->course->start_date->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $enrollment->status }}
                                </span>
                            </td>

                            <td>
                                {{-- EDIT: ADMIN DAN OPERATOR --}}
                                <a href="{{ route('enrollments.edit', $enrollment->id) }}"
                                   class="btn btn-warning btn-sm mb-1">
                                    Edit
                                </a>

                                {{-- HAPUS: KHUSUS ADMIN --}}
                                @if(auth()->check() && auth()->user()->role === 'admin')
                                    <form action="{{ route('enrollments.destroy', $enrollment->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus pendaftaran ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm mb-1">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data pendaftaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection