<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();

        $openCourses = Course::where('status', 'open')->count();

        $totalParticipants = Participant::count();

        $totalEnrollments = Enrollment::count();

        return view('dashboard.index', compact(
            'totalCourses',
            'openCourses',
            'totalParticipants',
            'totalEnrollments'
        ));
    }
}