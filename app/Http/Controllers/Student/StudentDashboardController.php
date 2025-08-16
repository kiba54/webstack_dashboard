<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Material;
use App\Models\StudentExamScore;
use App\Models\CourseCompletion;

class StudentDashboardController extends Controller
{
    public function index()
{
    $student = auth()->user();

    // Only get materials that belong to the student's course
    $materials = Material::with('exam')
                 ->where('course_id', $student->course_id)
                 ->get();

    // Get student's scores
    $scores = StudentExamScore::where('user_id', $student->id)->get()->keyBy('exam_id');

    // Check if all exams for the course materials are completed
    $allExamsCompleted = true;
    foreach ($materials as $material) {
        if ($material->exam && !isset($scores[$material->exam->id])) {
            $allExamsCompleted = false;
            break;
        }
    }

    return view('dashboards.student', [
        'materials' => $materials,
        'scores' => $scores,
        'completed' => $allExamsCompleted,
    ]);
}


    public function takeExam($examId)
    {
        $user = Auth::user();

        $exam = Exam::with(['questions.answers'])
            ->whereHas('material', function ($query) use ($user) {
                $query->where('course_id', $user->course_id);
            })->findOrFail($examId);

        return view('student.take-exam', compact('exam'));
    }

    public function submitExam(Request $request, $examId)
    {
        $user = Auth::user();
        $exam = Exam::with('questions.answers')->findOrFail($examId);

        $answers = $request->input('answers', []);
        $score = 0;

        foreach ($exam->questions as $question) {
            $correctAnswer = $question->answers->where('is_correct', true)->first();
            if ($correctAnswer && isset($answers[$question->id]) && $answers[$question->id] == $correctAnswer->id) {
                $score++;
            }
        }

        // Save or update the score in StudentExamScore table
        StudentExamScore::updateOrCreate(
            ['user_id' => $user->id, 'exam_id' => $exam->id],
            ['score' => $score]
        );

        return redirect()->route('student.dashboard')
            ->with('success', 'Exam submitted. You scored ' . $score . '/' . $exam->questions->count());
    }

    public function viewScore()
    {
        $user = Auth::user();

        // Get all exam scores
        $scores = StudentExamScore::where('user_id', $user->id)->get();

        $total = $scores->sum('score');
        $average = $scores->count() > 0 ? round($total / $scores->count(), 2) : 0;

        // Notify admin about course completion if not already notified
        if (!CourseCompletion::where('user_id', $user->id)->exists()) {
            CourseCompletion::create([
                'user_id' => $user->id,
                'course_id' => $user->course_id,
            ]);

            // Add admin notification code here if needed (email, notification, etc.)
        }

        return view('student.total_score', compact('scores', 'average'));
    }

    public function downloadCertificate()
{
    $student = auth()->user();

    $completion = CourseCompletion::where('user_id', $student->id)->first();

    if (!$completion || !$completion->certificate_path) {
        abort(404, 'Certificate not available.');
    }

    $filePath = storage_path('app/public/' . $completion->certificate_path);

    if (!file_exists($filePath)) {
        abort(404, 'Certificate file not found.');
    }

    return response()->download($filePath);
}

}
