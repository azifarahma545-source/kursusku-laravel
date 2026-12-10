@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Audit Log Aktivitas</h2>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('audit-logs.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Aktivitas</label>
                        <select name="action" class="form-select">
                            <option value="">Semua Aktivitas</option>
                            @foreach (['CREATE', 'UPDATE', 'DELETE'] as $action)
                                <option value="{{ $action }}" @selected(request('action') == $action)>
                                    {{ $action }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Modul</label>
                        <select name="module" class="form-select">
                            <option value="">Semua Modul</option>
                            @foreach (['Course', 'Participant', 'Enrollment'] as $module)
                                <option value="{{ $module }}" @selected(request('module') == $module)>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Nama Pengguna</label>
                        <input type="text" name="user_name"
                            class="form-control"
                            value="{{ request('user_name') }}"
                            placeholder="Cari nama...">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="date"
                            class="form-control"
                            value="{{ request('date') }}">
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary">Filter</button>
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>ID Data</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $logs->firstItem() + $loop->index }}</td>
                            <td>{{ $log->user_name }}</td>
                            <td>{{ ucfirst($log->role ?? '-') }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->module }}</td>
                            <td>{{ $log->record_id ?? '-' }}</td>
                            <td>{{ $log->description }}</td>
                            <td>{{ $log->ip_address ?? '-' }}</td>
                            <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada aktivitas tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection