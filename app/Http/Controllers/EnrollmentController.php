<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;

class EnrollmentController extends Controller
{
    public function index()
    {
        $courseId = request('course_id');

        $courses = Course::query()->orderBy('name')->get();
        $selectedCourse = $courseId ? $courses->firstWhere('id', (int) $courseId) : null;

        $enrollments = Enrollment::query()
            ->with(['course', 'student'])
            ->when($courseId, fn ($builder) => $builder->where('course_id', $courseId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalByCourse = Enrollment::query()
            ->selectRaw('course_id, COUNT(*) as total')
            ->groupBy('course_id')
            ->pluck('total', 'course_id');

        $selectedCourseTotal = $selectedCourse
            ? (int) ($totalByCourse[$selectedCourse->id] ?? 0)
            : null;

        return view('enrollments.index', compact(
            'enrollments',
            'courses',
            'totalByCourse',
            'selectedCourse',
            'selectedCourseTotal'
        ));
    }

    public function create()
    {
        $courses = Course::published()->orderBy('name')->get();

        return view('enrollments.create', compact('courses'));
    }

    public function store(EnrollmentRequest $request)
    {
        $data = $request->validated();

        $student = Student::firstOrCreate(
            ['email' => $data['email']],
            ['name' => $data['name']]
        );

        if ($student->name !== $data['name']) {
            $student->update(['name' => $data['name']]);
        }

        Enrollment::firstOrCreate(
            ['course_id' => $data['course_id'], 'student_id' => $student->id],
            ['enrolled_at' => now()]
        );

        return redirect()->route('enrollments.index')->with('success', 'Đăng ký học thành công.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return back()->with('success', 'Xóa đăng ký thành công.');
    }
}
