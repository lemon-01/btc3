@extends('layouts.master')

@section('title', 'Đăng ký học')

@section('content')
    <div class="page-header">
        <h1>Đăng ký học</h1>
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">Đăng ký học viên</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('enrollments.index') }}" class="grid grid-3">
            <div>
                <label class="label">Khóa học</label>
                <select name="course_id" class="select">
                    <option value="">Tất cả khóa học</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; align-items:end; gap:8px;">
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline">Đặt lại</a>
            </div>
        </form>
    </div>

    @if($selectedCourse)
        <div class="card">
            <strong>Tổng số học viên của khóa "{{ $selectedCourse->name }}":</strong> {{ $selectedCourseTotal }}
        </div>
    @endif

    <x-table :headers="['Khóa học', 'Học viên', 'Email', 'Ngày đăng ký', 'Tổng học viên trong khóa', 'Hành động']">
        @forelse($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->course->name }}</td>
                <td>{{ $enrollment->student->name }}</td>
                <td>{{ $enrollment->student->email }}</td>
                <td>{{ optional($enrollment->enrolled_at)->format('d/m/Y H:i') ?? '-' }}</td>
                <td>{{ $totalByCourse[$enrollment->course_id] ?? 0 }}</td>
                <td>
                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" onsubmit="return confirm('Bạn có chắc muốn xóa đăng ký này?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Không có dữ liệu đăng ký.</td></tr>
        @endforelse
    </x-table>

    {{ $enrollments->links() }}
@endsection
