@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-xl font-bold mb-4">Add New Course</h2>

    <form method="POST" action="{{ route('admin.courses.store') }}">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input type="text" name="duration" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price (₦)</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <button class="btn btn-success">Create Course</button>
    </form>
</div>
@endsection
