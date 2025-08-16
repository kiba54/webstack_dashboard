<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MarketerController extends Controller
{
    public function create()
    {
        return view('admin.add-marketer');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'marketer',
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Marketer added successfully with referral code.');
    }

    public function index()
    {
        $marketers = User::where('role', 'marketer')->latest()->get();
        return view('admin.marketers.index', compact('marketers'));
    }

    public function destroy($id)
    {
        $marketer = User::where('role', 'marketer')->findOrFail($id);
        $marketer->delete();

        return redirect()->back()->with('success', 'Marketer deleted successfully.');
    }
}

