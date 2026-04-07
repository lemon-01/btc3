@extends('layouts.master')

@section('title', 'Khóa học')

@section('content')
    <div class="page-header">
        <h1>Khóa học</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Thêm khóa học</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('courses.index') }}" class="grid grid-4">
            <div>
                <label class="label">Tìm theo tên</label>
                <input type="text" name="search" class="input" value="{{ request('search') }}" placeholder="Laravel, React...">
            </div>
            <div>
                <label class="label">Trạng thái</label>
                <select name="status" class="select">
                    <option value="">Tất cả</option>
                    <option value="draft" @selected(request('status') === 'draft')>draft</option>
                    <option value="published" @selected(request('status') === 'published')>published</option>
                </select>
            </div>
            <div>
                <label class="label">Giá từ</label>
                <input type="number" name="min_price" class="input" step="0.01" value="{{ request('min_price') }}">
            </div>
            <div>
                <label class="label">Giá đến</label>
                <input type="number" name="max_price" class="input" step="0.01" value="{{ request('max_price') }}">
            </div>

            <div>
                <label class="label">Sắp xếp theo</label>
                <select name="sort_by" class="select">
                    <option value="created_at" @selected(request('sort_by', 'created_at') === 'created_at')>Ngày tạo</option>
                    <option value="price" @selected(request('sort_by') === 'price')>Giá</option>
                    <option value="students_count" @selected(request('sort_by') === 'students_count')>Số học viên</option>
                </select>
            </div>
            <div>
                <label class="label">Thứ tự</label>
                <select name="sort_dir" class="select">
                    <option value="desc" @selected(request('sort_dir', 'desc') === 'desc')>Giảm dần</option>
                    <option value="asc" @selected(request('sort_dir') === 'asc')>Tăng dần</option>
                </select>
            </div>
            <div>
                <label class="label">Hiển thị đã xóa</label>
                <select name="only_trashed" class="select">
                    <option value="0">Không</option>
                    <option value="1" @selected(request('only_trashed') == '1')>Chỉ đã xóa</option>
                </select>
            </div>
            <div style="display:flex; align-items:end; gap:8px;">
                <button class="btn btn-primary" type="submit">Lọc</button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline">Đặt lại</a>
            </div>
        </form>
    </div>

    <x-table :headers="['Ảnh', 'Tên', 'Giá', 'Trạng thái', 'Số bài học', 'Số học viên', 'Hành động']">
        @forelse($courses as $course)
            <tr>
                <td>
                    @if($course->image)
                        <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" class="thumb">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $course->name }}</td>
                <td>{{ number_format((float) $course->price, 0, ',', '.') }} VND</td>
                <td><x-status-badge :status="$course->status" /></td>
                <td>{{ $course->lessons_count }}</td>
                <td>{{ $course->students_count }}</td>
                <td>
                    <div class="row-actions">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-outline">Chi tiết</a>
                        <a href="{{ route('courses.edit', $course) }}" class="btn btn-outline">Cập nhật</a>
                        <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-outline">Bài học</a>

                        @if($course->trashed())
                            <form method="POST" action="{{ route('courses.restore', $course->id) }}">
                                @csrf
                                <button class="btn btn-primary" type="submit">Khôi phục</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Bạn có chắc muốn xóa khóa học này?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Xóa</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Không tìm thấy khóa học.</td>
            </tr>
        @endforelse
    </x-table>

    {{ $courses->links() }}
@endsection
