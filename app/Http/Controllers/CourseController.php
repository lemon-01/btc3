<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::query()
            ->with(['lessons', 'enrollments'])
            ->withCount(['lessons', 'enrollments as students_count']);

        if ($request->boolean('only_trashed')) {
            $query->onlyTrashed();
        } elseif ($request->boolean('with_trashed')) {
            $query->withTrashed();
        }

        $query
            ->when($request->filled('search'), function ($builder) use ($request) {
                $keyword = $request->string('search');
                $builder->where('name', 'like', "%{$keyword}%");
            })
            ->when($request->filled('status'), fn ($builder) => $builder->where('status', $request->string('status')))
            ->priceBetween(
                $request->filled('min_price') ? (float) $request->input('min_price') : null,
                $request->filled('max_price') ? (float) $request->input('max_price') : null
            );

        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');

        if (! in_array($sortBy, ['price', 'students_count', 'created_at'], true)) {
            $sortBy = 'created_at';
        }

        if (! in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'desc';
        }

        $courses = $query->orderBy($sortBy, $sortDir)->paginate(8)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['slug'] ?? $data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công.');
    }

    public function show(Course $course)
    {
        $course->load(['lessons', 'enrollments.student']);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        $slugSource = $data['slug'] ?? $data['name'];
        $data['slug'] = $this->generateUniqueSlug($slugSource, $course->id);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        } else {
            unset($data['image']);
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Cập nhật khóa học thành công.');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return back()->with('success', 'Đã chuyển khóa học vào thùng rác.');
    }

    public function restore(int $id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $course->restore();

        return back()->with('success', 'Khôi phục khóa học thành công.');
    }

    private function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source);
        $slug = $baseSlug;
        $index = 1;

        while (
            Course::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($builder) => $builder->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $index;
            $index++;
        }

        return $slug;
    }
}
