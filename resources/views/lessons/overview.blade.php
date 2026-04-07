@extends('layouts.master')

@section('title', 'Bài học')

@section('content')
    <div class="page-header">
        <h1>Quản lý bài học theo khóa học</h1>
    </div>

    <x-table :headers="['Khóa học', 'Số bài học', 'Hành động']">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->name }}</td>
                <td>{{ $course->lessons_count }}</td>
                <td>
                    <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-primary">Xem danh sách bài học</a>
                    <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-outline">Thêm bài học</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">Chưa có khóa học nào.</td>
            </tr>
        @endforelse
    </x-table>

    {{ $courses->links() }}
@endsection
