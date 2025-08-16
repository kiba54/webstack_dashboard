<?php

namespace App\Http\Controllers\Marketer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index()
    {
        $marketer = Auth::user();

        $referrals = $marketer->referrals()->latest()->paginate(10);

        return view('marketer.referrals.index', compact('referrals'));
    }
}
