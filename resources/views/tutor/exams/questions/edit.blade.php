@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Question</h3>

    <form action="{{ route('tutor.exams.questions.update', $question->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Question</label>
            <textarea name="question" class="form-control" required>{{ $question->question }}</textarea>
        </div>

        <div class="mb-3">
            <label>Options</label>
            @foreach ($question->answers as $i => $answer)
                <input type="text" name="options[]" class="form-control mb-2" value="{{ $answer->answer }}" required>
            @endforeach
        </div>

        <div class="mb-3">
            <label>Correct Answer</label>
            <select name="correct_answer" class="form-select" required>
                @foreach ($question->answers as $i => $answer)
                    <option value="{{ $i }}" @if($answer->is_correct) selected @endif>Option {{ chr(65 + $i) }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update Question</button>
    </form>
</div>
@endsection
