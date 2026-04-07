@extends('layouts.master')

@section('title', 'Đăng ký học')

@section('content')
    <div class="page-header">
        <h1>Đăng ký học viên</h1>
        <a href="{{ route('enrollments.index') }}" class="btn btn-outline">Quay lại</a>
    </div>

    <x-form :action="route('enrollments.store')">
        <div class="grid grid-2">
            <div>
                <label class="label">Khóa học</label>
                <select name="course_id" class="select" required>
                    <option value="">Chọn khóa học</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Tên học viên</label>
                <input type="text" name="name" class="input" value="{{ old('name') }}" required>
            </div>
        </div>

        <div>
            <label class="label">Email</label>
            <input type="email" name="email" class="input" value="{{ old('email') }}" required>
        </div>

        <div style="margin-top: 14px; display:flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Đăng ký</button>
        </div>
    </x-form>
@endsection
