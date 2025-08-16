
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Exam Question</h2>

    <form action="{{ route('tutor.exams.store', ['material' => $material->id]) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="question" class="form-label">Question</label>
            <textarea name="question" id="question" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Options</label>
            <input type="text" name="option_a" class="form-control mb-2" placeholder="Option A" required>
            <input type="text" name="option_b" class="form-control mb-2" placeholder="Option B" required>
            <input type="text" name="option_c" class="form-control mb-2" placeholder="Option C" required>
            <input type="text" name="option_d" class="form-control mb-2" placeholder="Option D" required>
        </div>

        <div class="mb-3">
            <label for="correct_answer" class="form-label">Correct Answer</label>
            <select name="correct_answer" id="correct_answer" class="form-select" required>
                <option value="">Select Correct Option</option>
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Add Exam</button>
    </form>
</div>
@endsection
