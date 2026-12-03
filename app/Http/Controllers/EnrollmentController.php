<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class EnrollmentController extends Controller
{
    // Menampilkan laporan pendaftaran
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    // Form pendaftaran Admin dan Operator
    public function create()
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    // Menyimpan pendaftaran
    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(
                    fn ($query) => $query->where('status', 'open')
                ),
            ],
        ], [
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
        ]);

        $alreadyRegistered = Enrollment::where(
            'participant_id',
            $data['participant_id']
        )
            ->where('course_id', $data['course_id'])
            ->exists();

        if ($alreadyRegistered) {
            return back()
                ->withErrors([
                    'course_id' => 'Peserta sudah terdaftar pada kursus tersebut.',
                ])
                ->withInput();
        }

        Enrollment::create([
            'participant_id' => $data['participant_id'],
            'course_id' => $data['course_id'],
            'status' => 'registered',
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    // Menampilkan formulir edit
    public function edit(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);

        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orWhere('id', $enrollment->course_id)
            ->orderBy('name')
            ->get();

        return view('enrollments.edit', compact(
            'enrollment',
            'participants',
            'courses'
        ));
    }

    // Memperbarui pendaftaran
    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(
                    fn ($query) => $query->where(function ($q) use ($enrollment) {
                        $q->where('status', 'open')
                            ->orWhere('id', $enrollment->course_id);
                    })
                ),
            ],
            'status' => ['required', 'string', 'max:50'],
        ], [
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
        ]);

        $duplicate = Enrollment::where('participant_id', $data['participant_id'])
            ->where('course_id', $data['course_id'])
            ->where('id', '!=', $enrollment->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'course_id' => 'Peserta sudah terdaftar pada kursus tersebut.',
                ])
                ->withInput();
        }

        $enrollment->update([
            'participant_id' => $data['participant_id'],
            'course_id' => $data['course_id'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    // Menghapus pendaftaran
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    // Formulir pendaftaran publik
    public function publicCreate()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.public-create', compact('courses'));
    }

    // Proses pendaftaran publik
    public function publicStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')->where(
                    fn ($query) => $query->where('status', 'open')
                ),
            ],
            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
            'photo.required' => 'Foto peserta wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Cari peserta berdasarkan email
        $participant = Participant::where('email', $data['email'])->first();

        // Cegah pendaftaran ganda
        if ($participant && Enrollment::where(
            'participant_id',
            $participant->id
        )->where('course_id', $data['course_id'])->exists()) {
            return back()
                ->withErrors([
                    'course_id' => 'Email ini sudah terdaftar pada kursus tersebut.',
                ])
                ->withInput();
        }

        // Simpan foto
        $photoPath = $request->file('photo')
            ->store('participants', 'public');

        // Buat atau perbarui peserta
        if (!$participant) {
            $participant = new Participant();
            $participant->email = $data['email'];
        } else {
            // Hapus foto lama setelah foto baru berhasil diunggah
            if ($participant->photo) {
                Storage::disk('public')->delete($participant->photo);
            }
        }

        $participant->name = $data['name'];
        $participant->phone = $data['phone'];
        $participant->photo = $photoPath;
        $participant->save();

        // Simpan pendaftaran
        Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $data['course_id'],
            'status' => 'registered',
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Pendaftaran kursus berhasil!');
    }
}