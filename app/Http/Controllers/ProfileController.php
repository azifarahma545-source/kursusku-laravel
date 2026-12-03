<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalCourses = Course::count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        return view('profile.index', compact(
            'user',
            'totalCourses',
            'totalParticipants',
            'totalEnrollments'
        ));
    }
}