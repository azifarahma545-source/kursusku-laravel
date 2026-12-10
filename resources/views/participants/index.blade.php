@extends('layouts.app')

@section('title', 'Data Peserta - KursusKu')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="pink-label">🌸 KELOLA PESERTA</span>
            <h2 class="fw-bold mt-2">Data Peserta</h2>
            <p class="text-muted">Daftar seluruh peserta KursusKu.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">
                ← Kembali ke Dashboard
            </a>

            <a href="{{ route('participants.create') }}"
               class="btn btn-primary">
                + Tambah Peserta
            </a>
        </div>
    </div>

    {{-- Pesan Berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Peserta --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($participants as $participant)
                            <tr>
                                <td>{{ $participants->firstItem() + $loop->index }}</td>

                                <td>
                                    @if ($participant->photo)
                                        <img src="{{ asset('storage/' . $participant->photo) }}"
                                             width="50"
                                             height="50"
                                             class="rounded-circle"
                                             style="object-fit: cover;">
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>{{ $participant->name }}</td>
                                <td>{{ $participant->email }}</td>
                                <td>{{ $participant->phone ?: '-' }}</td>

                                <td>
                                    <a href="{{ route('participants.edit', $participant) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('participants.destroy', $participant) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada data peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $participants->links() }}
        </div>
    </div>

</div>
@endsection