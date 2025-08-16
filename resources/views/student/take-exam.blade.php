@extends('layouts.app')

@section('content')
    <h2>Take your Exams wish you sucess</h2>

    <form action="{{ route('student.submit.exam', $exam->id) }}" method="POST">
        @csrf

        @foreach ($exam->questions as $index => $question)
            <div class="mb-4">
                <p><strong>Q{{ $index + 1 }}. {{ $question->question }}</strong></p>
                @foreach ($question->answers as $answer)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" required>
                        <label class="form-check-label">
                            {{ $answer->answer }}
                        </label>
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Submit Exam</button>
    </form>
@endsection
