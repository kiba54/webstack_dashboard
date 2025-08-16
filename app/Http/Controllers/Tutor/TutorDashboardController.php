<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Material;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamAnswer;
use Illuminate\Support\Facades\Auth;

class TutorDashboardController extends Controller
{
    public function index()
    {
        return view('dashboards.tutor');
    }

    public function viewStudents()
    {
        $students = User::where('role', 'student')
            ->where('course_id', Auth::user()->course_id)
            ->get();

        return view('tutor.students', compact('students'));
    }

    // Materials

    public function viewMaterials()
    {
        $materials = Material::where('course_id', Auth::user()->course_id)->get();
        return view('tutor.materials.index', compact('materials'));
    }

    public function addMaterialForm()
    {
        return view('tutor.materials.create');
    }

    public function storeMaterial(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
        ]);

        Material::create([
            'course_id' => Auth::user()->course_id,
            'title' => $request->title,
            'video_url' => $request->video_url,
        ]);

        return redirect()->route('tutor.materials')->with('success', 'Material added successfully.');
    }

    public function editMaterial($materialId)
    {
        $material = Material::where('id', $materialId)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        return view('tutor.materials.edit', compact('material'));
    }

    public function updateMaterial(Request $request, $materialId)
    {
        $material = Material::where('id', $materialId)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'video_url' => 'required|url',
        ]);

        $material->update([
            'title' => $request->title,
            'video_url' => $request->video_url,
        ]);

        return redirect()->route('tutor.materials')->with('success', 'Material updated successfully.');
    }

    public function deleteMaterial($materialId)
    {
        $material = Material::where('id', $materialId)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        // Delete related exams and questions & answers
        $exams = Exam::where('material_id', $material->id)->get();
        foreach ($exams as $exam) {
            foreach ($exam->questions as $question) {
                $question->answers()->delete();
            }
            $exam->questions()->delete();
            $exam->delete();
        }

        $material->delete();

        return redirect()->route('tutor.materials')->with('success', 'Material and its exams deleted successfully.');
    }

    // Exams
    public function createExam($materialId)
{
    $material = Material::where('id', $materialId)
        ->where('course_id', Auth::user()->course_id)
        ->firstOrFail();

    return view('tutor.exams.create', compact('material')); // ← instead of materialId
}

    public function storeExam(Request $request, $materialId)
    {
        // Validate material belongs to tutor's course
        $material = Material::where('id', $materialId)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        $exam = Exam::firstOrCreate([
            'material_id' => $materialId,
            'title' => 'Default Exam Title for Material ' . $materialId
        ]);

        $question = ExamQuestion::create([
            'exam_id' => $exam->id,
            'question' => $request->question
        ]);

        $options = ['A' => $request->option_a, 'B' => $request->option_b, 'C' => $request->option_c, 'D' => $request->option_d];

        foreach ($options as $key => $text) {
            ExamAnswer::create([
                'exam_question_id' => $question->id,
                'answer' => $text,
                'is_correct' => $key === $request->correct_answer,
            ]);
        }

        return redirect()->route('tutor.materials')->with('success', 'Exam question added.');
    }

    public function listQuestions($examId)
    {
        $exam = Exam::findOrFail($examId);

        // Check ownership via material -> course
        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        $questions = ExamQuestion::with('answers')->where('exam_id', $examId)->get();

        return view('tutor.exams.questions.index', compact('questions', 'examId'));
    }

    public function editQuestion($questionId)
    {
        $question = ExamQuestion::with('answers')->findOrFail($questionId);
        $exam = Exam::findOrFail($question->exam_id);

        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        return view('tutor.exams.questions.edit', compact('question'));
    }

    public function updateQuestion(Request $request, $questionId)
    {
        $question = ExamQuestion::findOrFail($questionId);
        $exam = Exam::findOrFail($question->exam_id);

        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        $request->validate([
            'question' => 'required',
            'options.*' => 'required',
            'correct_answer' => 'required|in:0,1,2,3',
        ]);

        $question->update(['question' => $request->question]);

        foreach ($question->answers as $index => $answer) {
            $answer->update([
                'answer' => $request->options[$index],
                'is_correct' => $index == $request->correct_answer,
            ]);
        }

        return redirect()->route('tutor.exams.questions.index', $question->exam_id)->with('success', 'Question updated.');
    }

    public function deleteQuestion($questionId)
    {
        $question = ExamQuestion::with('answers')->findOrFail($questionId);
        $exam = Exam::findOrFail($question->exam_id);

        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        $examId = $question->exam_id;

        $question->answers()->delete();
        $question->delete();

        return redirect()->route('tutor.exams.questions.index', $examId)->with('success', 'Question deleted.');
    }

    public function editExam($examId)
    {
        $exam = Exam::findOrFail($examId);
        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        return view('tutor.exams.edit', compact('exam'));
    }

    public function updateExam(Request $request, $examId)
    {
        $exam = Exam::findOrFail($examId);
        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $exam->update([
            'title' => $request->title,
        ]);

        return redirect()->route('tutor.materials')->with('success', 'Exam updated.');
    }

    public function deleteExam($examId)
    {
        $exam = Exam::findOrFail($examId);
        $material = Material::where('id', $exam->material_id)
            ->where('course_id', Auth::user()->course_id)
            ->firstOrFail();

        // Delete questions and answers
        foreach ($exam->questions as $question) {
            $question->answers()->delete();
        }
        $exam->questions()->delete();
        $exam->delete();

        return redirect()->route('tutor.materials')->with('success', 'Exam deleted.');
    }
}
