@extends('layouts.app')

@section('title', 'Data Kursus - KursusKu')

@section('content')
<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-2 mb-2"
                  style="background:#fce7f3;color:#be185d;">
                🌸 KURSUSKU
            </span>

            <h1 class="h3 fw-bold mb-1">Data Kursus</h1>
            <p class="text-muted mb-0">
                Kelola informasi dan program kursus KursusKu.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">
                ← Kembali ke Dashboard
            </a>

            <a href="{{ route('courses.create') }}"
               class="btn text-white"
               style="background:#db2777;">
                + Tambah Kursus
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABEL KURSUS --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header border-0 py-3"
             style="background:#fdf2f8;">
            <h5 class="mb-0 fw-bold" style="color:#be185d;">
                Daftar Program Kursus
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead style="background:#fff7fb;">
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Kursus</th>
                        <th>Biaya</th>
                        <th>Kuota</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $courses->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $course->code }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $course->name }}</strong>
                                <div class="small text-muted">
                                    {{ $course->description }}
                                </div>
                            </td>

                            <td>
                                Rp{{ number_format($course->fee, 0, ',', '.') }}
                            </td>

                            <td>{{ $course->quota }}</td>

                            <td>
                                {{ $course->start_date
                                    ? $course->start_date->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($course->status === 'open')
                                    <span class="badge rounded-pill"
                                          style="background:#dcfce7;color:#166534;">
                                        Dibuka
                                    </span>
                                @elseif($course->status === 'closed')
                                    <span class="badge rounded-pill"
                                          style="background:#fee2e2;color:#991b1b;">
                                        Ditutup
                                    </span>
                                @else
                                    <span class="badge rounded-pill"
                                          style="background:#fef3c7;color:#92400e;">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-wrap gap-2">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('courses.show', $course->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        Detail
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('courses.edit', $course->id) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    {{-- HAPUS KHUSUS ADMIN --}}
                                    @if(auth()->check() && auth()->user()->role === 'admin')
                                        <form action="{{ route('courses.destroy', $course->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8"
                                class="text-center text-muted py-5">
                                Belum ada data kursus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($courses->hasPages())
            <div class="card-body">
                {{ $courses->links() }}
            </div>
        @endif

    </div>

</div>
@endsection