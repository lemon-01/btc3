<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();

        $totalRevenue = Enrollment::query()
            ->join('courses', 'courses.id', '=', 'enrollments.course_id')
            ->sum('courses.price');

        $topCourse = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->first();

        $latestCourses = Course::query()
            ->latest()
            ->take(5)
            ->get();

        $courseStatistics = Course::query()
            ->select(['id', 'name', 'price'])
            ->withCount('enrollments')
            ->addSelect([
                'revenue' => Enrollment::query()
                    ->selectRaw('COALESCE(COUNT(*) * courses.price, 0)')
                    ->whereColumn('course_id', 'courses.id'),
            ])
            ->orderByDesc('enrollments_count')
            ->get();

        return view('dashboard', compact(
            'totalCourses',
            'totalStudents',
            'totalRevenue',
            'topCourse',
            'latestCourses',
            'courseStatistics',
        ));
    }
}
