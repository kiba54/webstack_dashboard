<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
   public function index()
{
    $totalStudents = User::where('role', 'student')->count();
    $totalTutors = User::where('role', 'tutor')->count();
    $totalMarketers = User::where('role', 'marketer')->count();

    $marketers = User::with(['referrals' => function ($query) {
        $query->where('role', 'student');
    }])->where('role', 'marketer')->get();

    $pendingStudents = User::where('role', 'student')->where('approved', false)->get();
    $pendingMarketers = User::where('role', 'marketer')->where('approved', false)->get();

    return view('dashboards.admin', compact(
        'totalStudents',
        'totalTutors',
        'totalMarketers',
        'marketers',
        'pendingStudents',
        'pendingMarketers'
    ));
}


}
