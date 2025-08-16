<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\AdminBankAccount;

class StudentPaymentController extends Controller
{
    /**
     * Show the payment proof upload form.
     */
    public function showPaymentForm()
    {
        $user = Auth::user();

        if ($user->approved) {
            return redirect()->route('student.dashboard');
        }

            $course = $user->course;  // Fetch course based on user's course_id

           $bankAccounts = AdminBankAccount::all(); // Fetch all bank account records

   return view('student.upload_payment', compact('bankAccounts', 'course'));
    }

    /**
     * Handle the submission of payment proof.
     */
    public function submitPaymentProof(Request $request)
    {
        $request->validate([
            'payment_proof' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $user = Auth::user();

        $filePath = $request->file('payment_proof')->store('payment_proofs', 'public');

        $user->payment_proof = $filePath;
        $user->approved = false;
        $user->save();

        return redirect()->route('payment.pending')->with('status', 'Payment proof uploaded. Please wait for approval.');
    }

    /**
     * Show the pending approval notice.
     */
    public function pendingApproval()
    {
        $user = Auth::user();

        if ($user->approved) {
            return redirect()->route('student.dashboard');
        }

        return view('student.pending_approval');
    }
}
