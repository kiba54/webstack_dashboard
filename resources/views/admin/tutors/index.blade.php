@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Tutors</h2>

    <a href="{{ route('admin.tutors.create') }}" class="btn btn-success mb-3">Add New Tutor</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tutors as $tutor)
                <tr>
                    <td>{{ $tutor->name }}</td>
                    <td>{{ $tutor->email }}</td>
                    <td>{{ $tutor->course->title ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('admin.tutors.edit', $tutor->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('admin.tutors.destroy', $tutor->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
