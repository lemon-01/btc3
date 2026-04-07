@extends('layouts.master')

@section('title', 'Chi tiết khóa học')

@section('content')
    <div class="page-header">
        <h1>{{ $course->name }}</h1>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline">Sửa</a>
            <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-primary">Bài học</a>
        </div>
    </div>

    <div class="grid grid-2">
        <x-course-card :course="$course" />

        <div class="card">
            <h3>Tổng quan</h3>
            <p><strong>Slug:</strong> {{ $course->slug }}</p>
            <p><strong>Số bài học:</strong> {{ $course->lessons->count() }}</p>
            <p><strong>Số học viên:</strong> {{ $course->enrollments->count() }}</p>
            <p class="muted">{{ $course->description }}</p>
        </div>
    </div>
@endsection
