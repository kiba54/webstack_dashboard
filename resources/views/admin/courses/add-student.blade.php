@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Student</h2>

    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Student Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Student Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="course_id" class="form-label">Select Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Choose a course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Temporary Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <input type="hidden" name="role" value="student">

        <button type="submit" class="btn btn-primary">Add Student</button>
    </form>
</div>
@endsection