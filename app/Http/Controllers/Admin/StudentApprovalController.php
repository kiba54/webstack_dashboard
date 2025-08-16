<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentApprovalController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')
                        ->whereNotNull('payment_proof')
                        ->where('approved', false)
                        ->get();

        return view('admin.students.pending', compact('students'));
    }

    public function approve($id)
    {
        $student = User::findOrFail($id);
        $student->approved = true;
        $student->save();

        return redirect()->back()->with('success', 'Student approved successfully!');
    }

    public function download($id)
    {
        $student = User::findOrFail($id);
        return Storage::disk('public')->download($student->payment_proof);
    }
}

