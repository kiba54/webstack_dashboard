@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">My Study Materials</h2>

    <a href="{{ route('tutor.materials.create') }}" class="btn btn-primary mb-3">+ Add Material</a>

    @if ($materials->count() > 0)
        <div class="list-group">
            @foreach ($materials as $material)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5>{{ $material->title }}</h5>
                            <p>
                                <a href="{{ $material->video_url }}" target="_blank" class="text-decoration-none">
                                    🎥 Watch Video
                                </a>
                            </p>
                        </div>

                        <div class="btn-group" role="group">
                            <a href="{{ route('tutor.exams.create', $material->id) }}" class="btn btn-sm btn-outline-success">
                                ➕ Add Exam
                            </a>
                            <a href="{{ route('tutor.materials.edit', $material->id) }}" class="btn btn-sm btn-outline-primary">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('tutor.materials.delete', $material->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this material?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            No materials uploaded yet.
        </div>
    @endif
</div>
@endsection

