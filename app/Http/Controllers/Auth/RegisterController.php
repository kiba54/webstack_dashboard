<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     */
    protected function redirectTo()
    {
        $role = auth()->user()->role;

        return match ($role) {
            'admin' => '/admin/dashboard',
            'tutor' => '/tutor/dashboard',
            'marketer' => '/waiting-approval',
            'student' => '/upload-payment',
            default => '/home',
        };
    }

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        $courses = Course::all(); // Load courses for the registration dropdown
        return view('auth.register', compact('courses'));
    }

    /**
     * Get a validator for an incoming registration request.
     */
    protected function validator(array $data)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:student,marketer'],
            'referred_by' => ['nullable', 'exists:users,referral_code'],
        ];

        if (isset($data['role']) && $data['role'] === 'student') {
            $rules['course_id'] = ['required', 'exists:courses,id'];
        }

        return Validator::make($data, $rules);
    }

    /**
     * Create a new user instance after a valid registration.
     */
    protected function create(array $data)
    {
        return User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'password'    => Hash::make($data['password']),
            'role'        => $data['role'],
            'course_id'   => $data['course_id'] ?? null,
            'referred_by' => $data['referred_by'] ?? null,
            'approved'    => false,
        ]);
    }

    /**
     * Logic after successful registration (auto login already happens).
     */
    protected function registered(Request $request, $user)
    {
        return redirect($this->redirectTo());
    }
}
