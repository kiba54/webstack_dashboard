@extends('layouts.app')

@section('content')
<h2>Edit Material</h2>

<form action="{{ route('tutor.materials.update', $material->id) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="title" value="{{ $material->title }}" required><br>
    <input type="url" name="video_url" value="{{ $material->video_url }}" required><br>
    <button type="submit">Update</button>
</form>
@endsection
