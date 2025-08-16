@extends('layouts.app')

@section('content')
<h2>Welcome {{ auth()->user()->name }}</h2>

@foreach ($materials as $material)
    <div class="card mb-3">
        <div class="card-body">
            <h5>{{ $material->title }}</h5>
            <a href="{{ $material->video_url }}" target="_blank">Watch Video</a>

            @if ($material->exam)
                @if (isset($scores[$material->exam->id]))
                    <p>Score: {{ $scores[$material->exam->id]->score }}%</p>
                @else
                    <a href="{{ route('student.take.exam', $material->exam->id) }}" class="btn btn-sm btn-primary">Take Exam</a>
                @endif
            @endif
        </div>
    </div>
@endforeach

@if ($completed)
    <!-- Modal or section -->
    <div class="alert alert-success">
        <h4>🎉 Congratulations! You’ve completed this course.</h4>
        <a href="{{ route('student.view.score') }}" class="btn btn-success">View Total Score</a>
    </div>
@endif

@if ($completed)
    <a href="{{ route('student.download.certificate') }}" class="btn btn-primary">Download Certificate</a>
@endif



@endsection