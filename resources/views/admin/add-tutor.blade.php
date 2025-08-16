@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Tutor</h2>

    <form action="{{ route('admin.tutors.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Assign Course:</label>
            <select name="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }} ({{ $course->duration }})</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Add Tutor</button>
    </form>
</div>
@endsection
