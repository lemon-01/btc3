@extends('layouts.master')

@section('title', 'Sửa khóa học')

@section('content')
    <div class="page-header">
        <h1>Sửa khóa học</h1>
    </div>

    <x-form :action="route('courses.update', $course)" method="PUT" enctype="multipart/form-data">
        @include('courses._form', ['course' => $course])
    </x-form>
@endsection
