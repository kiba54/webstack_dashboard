@extends('layouts.auth')

@section('content')
<div class="w-100">
    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Full Name --}}
        <div class="mb-3">
            <label for="name" class="form-label text-black">{{ __('Full Name') }}</label>
            <input id="name" type="text" name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required autofocus>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label text-black">{{ __('Email Address') }}</label>
            <input id="email" type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Role --}}
        <div class="mb-3">
            <label for="role" class="form-label text-black">Register As</label>
            <select name="role" id="role"
                class="form-select @error('role') is-invalid @enderror"
                onchange="toggleCourse()" required>
                <option value="">-- Select Role --</option>
                <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                <option value="marketer" {{ old('role') == 'marketer' ? 'selected' : '' }}>Marketer</option>
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Course Selection --}}
        <div class="mb-3" id="course-wrapper" style="display: none;">
            <label for="course_id" class="form-label text-black">Select Course</label>
            <select name="course_id" class="form-select">
                <option value="">-- Choose Course --</option>
                @foreach(App\Models\Course::all() as $course)
                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                        {{ $course->title }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label text-black">{{ __('Password') }}</label>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-3">
            <label for="password-confirm" class="form-label text-black">{{ __('Confirm Password') }}</label>
            <input id="password-confirm" type="password" name="password_confirmation"
                class="form-control" required>
        </div>

        {{-- Referral Code --}}
        <div class="mb-3">
            <label for="referred_by" class="form-label text-black">
                Referral Code <small class="text-muted">(Optional)</small>
            </label>
            <input type="text" name="referred_by"
                class="form-control @error('referred_by') is-invalid @enderror"
                value="{{ old('referred_by') }}" placeholder="Enter referral code if any">
            @error('referred_by')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
                {{ __('Register') }}
            </button>
        </div>

        {{-- Already have an account --}}
        <div class="text-center mt-4">
            <span class="text-black">Already have an account?</span>
            <a href="{{ route('login') }}" class="text-info">Login here</a>
        </div>
    </form>

    {{-- Go Back Home Button --}}
    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="btn btn-outline-primary">
            <i class="fa fa-home me-1"></i> Go Back Home
        </a>
    </div>
</div>

{{-- Role toggle script --}}
<script>
    function toggleCourse() {
        const role = document.getElementById('role').value;
        const courseWrapper = document.getElementById('course-wrapper');
        courseWrapper.style.display = role === 'student' ? 'block' : 'none';
    }
    window.onload = toggleCourse;
</script>
@endsection
