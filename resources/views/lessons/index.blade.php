@extends('layouts.master')

@section('title', 'Bài học')

@section('content')
    <div class="page-header">
        <h1>Danh sách bài học của {{ $course->name }}</h1>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('courses.show', $course) }}" class="btn btn-outline">Quay lại khóa học</a>
            <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">Thêm bài học</a>
        </div>
    </div>

    <x-table :headers="['Thứ tự', 'Tiêu đề', 'Video URL', 'Hành động']">
        @forelse($lessons as $lesson)
            <tr>
                <td>{{ $lesson->order }}</td>
                <td>{{ $lesson->title }}</td>
                <td>
                    @if($lesson->video_url)
                        <a href="{{ $lesson->video_url }}" target="_blank">Mở video</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('lessons.edit', $lesson) }}" class="btn btn-outline">Sửa</a>
                        <form method="POST" action="{{ route('lessons.destroy', $lesson) }}" onsubmit="return confirm('Bạn có chắc muốn xóa bài học này?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Xóa</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Không có bài học nào.</td></tr>
        @endforelse
    </x-table>

    {{ $lessons->links() }}
@endsection
