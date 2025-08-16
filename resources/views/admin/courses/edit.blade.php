@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-xl font-bold mb-4">Edit Course</h2>

    <form method="POST" action="{{ route('admin.courses.update', $course->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $course->title }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $course->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input type="text" name="duration" class="form-control" value="{{ $course->duration }}" required>
        </div>

        <div class="mb-3">
            <label>Price (₦)</label>
            <input type="number" name="price" class="form-control" value="{{ $course->price }}" required>
        </div>

        <button class="btn btn-primary">Update Course</button>
    </form>
</div>
@endsection
