<?php

namespace App\Http\Controllers\Marketer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{public function index()
{
    $marketer = Auth::user();

    // Ensure the user is actually a marketer
    if ($marketer->role !== 'marketer') {
        abort(403, 'Unauthorized');
    }

    // Get referral link (you can define your base URL here)
    $referralLink = url('/register?ref=' . $marketer->referral_code);

    // Get referrals
    $referrals = $marketer->referrals;
    $referralsCount = $referrals->count();

    return view('dashboards.marketer', compact('referralLink', 'referrals', 'referralsCount'));
}

}
