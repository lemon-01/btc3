@extends('layouts.master')

@section('title', 'Thêm khóa học')

@section('content')
    <div class="page-header">
        <h1>Thêm khóa học</h1>
    </div>

    <x-form :action="route('courses.store')" enctype="multipart/form-data">
        @include('courses._form')
    </x-form>
@endsection
