@extends('layouts.app')

@section('content')
<h2>Exam Questions</h2>

<ul>
@foreach($questions as $question)
    <li>
        <strong>{{ $question->question }}</strong><br>
        <ul>
            @foreach($question->answers as $index => $answer)
                <li>
                    {{ chr(65 + $index) }}. {{ $answer->answer }}
                    @if($answer->is_correct) <strong>(Correct)</strong> @endif
                </li>
            @endforeach
        </ul>
        <a href="{{ route('tutor.exams.questions.edit', $question->id) }}">Edit</a>
        <form action="{{ route('tutor.exams.questions.delete', $question->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>
@endsection
