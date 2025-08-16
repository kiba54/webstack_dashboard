@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Study Material</h2>

    <form action="{{ route('tutor.materials.store') }}" method="POST">
      
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Material Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="video_url" class="form-label">Video URL (YouTube, etc)</label>
            <input type="url" name="video_url" id="video_url" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save Material</button>
    </form>
</div>
@endsection
