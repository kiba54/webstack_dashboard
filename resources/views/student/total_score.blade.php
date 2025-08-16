@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Total Course Score</h2>

        <p>Hello, {{ auth()->user()->name }} 👋</p>
        <p>Your average score for this course is: <strong>{{ round($average, 2) }}%</strong></p>

        <p>🎓 Congratulations on completing the course!</p>

        <a href="{{ route('student.download.certificate') }}" class="btn btn-primary">
            🎓 Download Graduation Certificate
        </a>
    </div>
@endsection
