<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentExamScore;
use App\Models\User;
use App\Models\CourseCompletion;

class StudentResultController extends Controller
{
    public function index()
{
    $students = User::where('role', 'student')->get();

    return view('admin.student_results.index', compact('students'));
}

public function show($id)
{
    $student = User::findOrFail($id);
    $scores = StudentExamScore::where('user_id', $student->id)->get();
    $average = $scores->count() > 0 ? round($scores->sum('score') / $scores->count(), 2) : 0;

    $courseCompletion = CourseCompletion::where('user_id', $student->id)->first();

    return view('admin.student_results.show', compact('student', 'scores', 'average', 'courseCompletion'));
}

public function uploadCertificate(Request $request, $id)
{
    $request->validate([
        'certificate' => 'required|image|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $courseCompletion = CourseCompletion::where('user_id', $id)->firstOrFail();

    if ($request->hasFile('certificate')) {
        $file = $request->file('certificate');
        $path = $file->store('certificates', 'public'); // stores in storage/app/public/certificates

        $courseCompletion->certificate_path = $path;
        $courseCompletion->save();
    }

    return redirect()->back()->with('success', 'Certificate uploaded successfully.');
}
}
