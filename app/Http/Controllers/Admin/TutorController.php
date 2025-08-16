<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TutorController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('admin.add-tutor', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'course_id' => 'required|exists:courses,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'tutor',
            'course_id' => $validated['course_id'],
        ]);

        return redirect()->route('admin.tutors.index')->with('success', 'Tutor added successfully.');
    }

    public function index()
{
    $tutors = User::where('role', 'tutor')->with('course')->latest()->get();
    return view('admin.tutors.index', compact('tutors'));
}


public function edit($id)
{
    $tutor = User::where('role', 'tutor')->findOrFail($id);
    $courses = Course::all();
    return view('admin.tutors.edit', compact('tutor', 'courses'));
}

public function update(Request $request, $id)
{
    $tutor = User::where('role', 'tutor')->findOrFail($id);

    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $tutor->id,
        'course_id' => 'required|exists:courses,id',
    ]);

    $tutor->update($validated);

    return redirect()->route('admin.tutors.index')->with('success', 'Tutor updated successfully.');
}

public function destroy($id)
{
    $tutor = User::where('role', 'tutor')->findOrFail($id);
    $tutor->delete();

    return redirect()->route('admin.tutors.index')->with('success', 'Tutor deleted.');
}


}

