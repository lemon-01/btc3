@extends('layouts.master')

@section('title', 'Sửa bài học')

@section('content')
    <div class="page-header">
        <h1>Sửa bài học: {{ $lesson->title }}</h1>
    </div>

    <x-form :action="route('lessons.update', $lesson)" method="PUT">
        @include('lessons._form', ['lesson' => $lesson, 'course' => $course])
    </x-form>
@endsection
