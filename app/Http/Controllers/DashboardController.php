<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI utama
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        // 3 KPI tambahan
        $closedCourses = Course::where('status', 'closed')->count();
        $draftCourses = Course::where('status', 'draft')->count();
        $coursesWithoutEnrollments = Course::doesntHave('enrollments')->count();

        // Grafik jumlah pendaftaran per kursus
        $courseStats = Course::withCount('enrollments')
            ->orderBy('name')
            ->get();

        $courseLabels = $courseStats->pluck('name')->values();
        $courseEnrollmentData = $courseStats->pluck('enrollments_count')->values();

        // Grafik tren pendaftaran per bulan
        $enrollmentStats = Enrollment::whereNotNull('created_at')
            ->orderBy('created_at')
            ->get()
            ->groupBy(function ($enrollment) {
                return $enrollment->created_at->format('Y-m');
            });

        $trendLabels = $enrollmentStats->keys()->values();
        $trendData = $enrollmentStats->map->count()->values();

        return view('dashboard.index', compact(
            'totalCourses',
            'openCourses',
            'totalParticipants',
            'totalEnrollments',
            'closedCourses',
            'draftCourses',
            'coursesWithoutEnrollments',
            'courseLabels',
            'courseEnrollmentData',
            'trendLabels',
            'trendData'
        ));
    }
}