<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MarketerApprovalController extends Controller
{
    public function index()
    {
        $pendingMarketers = User::where('role', 'marketer')->where('approved', false)->get();
        return view('admin.approve-marketers', compact('pendingMarketers'));
    }

    public function approve($id)
    {
        $marketer = User::where('role', 'marketer')->findOrFail($id);
        $marketer->approved = true;
        $marketer->save();

        return redirect()->route('admin.marketers.pending')->with('success', 'Marketer approved successfully.');
    }
}

