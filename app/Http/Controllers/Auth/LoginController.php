<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login based on role.
     */
    protected function redirectTo()
    {
        $role = auth()->user()->role;

        return match ($role) {
            'admin' => '/admin/dashboard',
            'tutor' => '/tutor/dashboard',
            'marketer' => '/marketer/dashboard',
            'student' => '/student/dashboard',
            default => '/home',
        };
    }

    /**
     * Handle post-authentication logic.
     */
    protected function authenticated(Request $request, $user)
    {
        // Redirect students or marketers if not approved
        if (in_array($user->role, ['student', 'marketer']) && !$user->approved) {
            // Do NOT logout — let them stay logged in and access upload/payment pages
            $redirectUrl = $user->role === 'student'
                ? '/upload-payment'
                : '/waiting-approval';

            return redirect($redirectUrl)->with('message', 'Your account is awaiting approval.');
        }

        return redirect()->intended($this->redirectTo());
    }

    /**
     * Controller constructor.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
