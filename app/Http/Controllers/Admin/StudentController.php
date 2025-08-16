<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('admin.add-student', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'course_id' => 'required|exists:courses,id',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'course_id' => $validated['course_id'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully');
    }

    public function index()
{
    $students = User::where('role', 'student')->with('course')->latest()->get();
    return view('admin.students.index', compact('students'));
}

public function edit($id)
{
    $student = User::where('role', 'student')->findOrFail($id);
    $courses = Course::all();
    return view('admin.students.edit', compact('student', 'courses'));
}

public function update(Request $request, $id)
{
    $student = User::where('role', 'student')->findOrFail($id);

    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $id,
        'course_id' => 'required|exists:courses,id',
    ]);

    $student->update($validated);

    return redirect()->route('admin.students.index')->with('success', 'Student updated successfully');
}

public function destroy($id)
{
    $student = User::where('role', 'student')->findOrFail($id);
    $student->delete();

    return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully');
}

}
