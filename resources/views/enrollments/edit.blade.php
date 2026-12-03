@extends('layouts.app')

@section('title', 'Edit Pendaftaran - KursusKu')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <span class="pink-label">🌸 KELOLA PENDAFTARAN</span>
                <h1 class="page-heading mt-2">Edit Pendaftaran</h1>
                <p class="text-muted">
                    Perbarui informasi pendaftaran peserta.
                </p>
            </div>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    <form method="POST"
                          action="{{ route('enrollments.update', $enrollment->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="participant_id" class="form-label">
                                Nama Peserta
                            </label>

                            <select name="participant_id"
                                    id="participant_id"
                                    class="form-select @error('participant_id') is-invalid @enderror">

                                @foreach ($participants as $participant)
                                    <option value="{{ $participant->id }}"
                                        {{ old('participant_id', $enrollment->participant_id) == $participant->id ? 'selected' : '' }}>
                                        {{ $participant->name }} - {{ $participant->email }}
                                    </option>
                                @endforeach
                            </select>

                            @error('participant_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="course_id" class="form-label">
                                Nama Kursus
                            </label>

                            <select name="course_id"
                                    id="course_id"
                                    class="form-select @error('course_id') is-invalid @enderror">

                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        {{ old('course_id', $enrollment->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label">
                                Status Pendaftaran
                            </label>

                            <select name="status"
                                    id="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                <option value="registered"
                                    {{ old('status', $enrollment->status) == 'registered' ? 'selected' : '' }}>
                                    Registered
                                </option>

                                <option value="accepted"
                                    {{ old('status', $enrollment->status) == 'accepted' ? 'selected' : '' }}>
                                    Accepted
                                </option>

                                <option value="rejected"
                                    {{ old('status', $enrollment->status) == 'rejected' ? 'selected' : '' }}>
                                    Rejected
                                </option>
                            </select>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('enrollments.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection