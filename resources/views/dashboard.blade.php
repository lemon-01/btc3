@extends('layouts.master')

@section('title', 'Tổng quan')

@section('content')
    <div class="page-header">
        <h1>Tổng quan</h1>
    </div>

    <div class="grid grid-4">
        <div class="card"><strong>Tổng khóa học:</strong> {{ $totalCourses }}</div>
        <div class="card"><strong>Tổng học viên:</strong> {{ $totalStudents }}</div>
        <div class="card"><strong>Tổng doanh thu:</strong> {{ number_format((float) $totalRevenue, 0, ',', '.') }} VND</div>
        <div class="card"><strong>Khóa học nhiều học viên nhất:</strong> {{ $topCourse?->name ?? 'Không có' }}</div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h3>5 khóa học mới nhất</h3>
            <ul>
                @forelse($latestCourses as $course)
                    <li>{{ $course->name }} ({{ $course->created_at->format('d/m/Y') }})</li>
                @empty
                    <li>Không có dữ liệu.</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <h3>Thống kê doanh thu và học viên theo khóa học</h3>
            <table>
                <thead>
                <tr>
                    <th>Khóa học</th>
                    <th>Học viên</th>
                    <th>Doanh thu</th>
                </tr>
                </thead>
                <tbody>
                @forelse($courseStatistics as $stat)
                    <tr>
                        <td>{{ $stat->name }}</td>
                        <td>{{ $stat->enrollments_count }}</td>
                        <td>{{ number_format((float) $stat->revenue, 0, ',', '.') }} VND</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Không có dữ liệu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
