<?php

namespace App\Http\Controllers;

use App\Http\Requests\LessonRequest;
use App\Models\Course;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function overview()
    {
        $courses = Course::query()
            ->withCount('lessons')
            ->orderBy('name')
            ->paginate(10);

        return view('lessons.overview', compact('courses'));
    }

    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->paginate(10);

        return view('lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

    public function store(LessonRequest $request, Course $course)
    {
        $course->lessons()->create($request->validated());

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Thêm bài học thành công.');
    }

    public function edit(Lesson $lesson)
    {
        return view('lessons.edit', [
            'lesson' => $lesson,
            'course' => $lesson->course,
        ]);
    }

    public function update(LessonRequest $request, Lesson $lesson)
    {
        $lesson->update($request->validated());

        return redirect()
            ->route('courses.lessons.index', $lesson->course)
            ->with('success', 'Cập nhật bài học thành công.');
    }

    public function destroy(Lesson $lesson)
    {
        $course = $lesson->course;
        $lesson->delete();

        return redirect()->route('courses.lessons.index', $course)->with('success', 'Xóa bài học thành công.');
    }
}
