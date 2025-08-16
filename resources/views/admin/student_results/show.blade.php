@extends('layouts.app')

@section('content')

<h2>Results for {{ $student->name }}</h2>

<ul>
@foreach ($scores as $score)
    <li>{{ $score->exam->title ?? 'Exam' }}: {{ $score->score }}</li>
@endforeach
</ul>

<p>Average: {{ $average }}</p>

<form action="{{ route('admin.student-results.upload-certificate', $student->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Upload Certificate:</label>
    <input type="file" name="certificate" required>
    <button type="submit">Upload</button>
</form>

@if ($courseCompletion && $courseCompletion->certificate_path)
    <p>Certificate uploaded ✅</p>
    <img src="{{ asset('storage/' . $courseCompletion->certificate_path) }}" width="200">
@endif
@endsection
