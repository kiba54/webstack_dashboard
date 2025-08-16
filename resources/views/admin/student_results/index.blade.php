@extends('layouts.app')

@section('content')

<h2>All Students</h2>
<ul>
@foreach ($students as $student)
    <li>
        {{ $student->name }} - 
        <a href="{{ route('admin.student-results.show', $student->id) }}">View Result</a>
    </li>
@endforeach
</ul>
@endsection
