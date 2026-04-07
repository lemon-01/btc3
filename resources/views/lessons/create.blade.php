@extends('layouts.master')

@section('title', 'Thêm bài học')

@section('content')
    <div class="page-header">
        <h1>Thêm bài học cho {{ $course->name }}</h1>
    </div>

    <x-form :action="route('courses.lessons.store', $course)">
        @include('lessons._form', ['course' => $course])
    </x-form>
@endsection
