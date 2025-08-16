<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet" />

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
    html, body {
        height: 100%;
        margin: 0;
    }

    #app {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .navbar-custom {
        background-color: #003366;
        height: 73px;
    }

    .sidebar {
    background-color: #004080;
    color: white;
    padding-top: 1rem;
    height: 100vh;
}


    .sidebar a {
        color:white;
        padding: 10px 20px;
        display: block;
        text-decoration: none;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background-color:#003366;
        color: #ffd700;
    }

    .navbar-brand img {
        height: 30px;
        width: 30px;
        object-fit: contain;
        margin-right: 10px;
    }

    /* Ensure sidebar links stack vertically */
    .sidebar .offcanvas-body {
        display: flex;
        flex-direction: column;
    }

    /* Large screen layout fix */
    @media (min-width: 768px) {
        .offcanvas-md.sidebar {
            position: fixed !important;
            transform: none !important;
            visibility: visible !important;
            top: 56px;
            bottom: 0;
            width: 220px;
            display: block !important;
            border: none;
        }

        .offcanvas-md.sidebar.offcanvas-start {
            left: 0;
        }

        main.content-area {
            margin-left: 220px;
        }

        .btn[data-bs-toggle="offcanvas"] {
            display: none;
        }
    }

    

    main.content-area {
        margin-top: 56px;
        padding: 2rem;
        background-color: #f8f9fa;
        flex-grow: 1;
        min-height: calc(100vh - 56px);
    }
    </style>

</head>
<body>
<div id="app">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-dark navbar-custom fixed-top shadow-sm">
        <div class="container-fluid">
            <!-- Sidebar Toggle Button (Mobile Only) -->
            <button class="btn btn-outline-light d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" />
                {{ config('app.name', 'Laravel') }}
            </a>

            <div>
                <!-- Left -->
                <ul class="navbar-nav me-auto"></ul>

                <!-- Right -->
                <ul class="navbar-nav ms-auto">
                    @guest
                        @if(Route::has('login'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                        @endif
                        @if(Route::has('register'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a></li>
                        @endif
                    @else
                        <li class="nav-item text-white">
                            <a >
                                {{ Auth::user()->name }}
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="offcanvas offcanvas-start offcanvas-md sidebar" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
        <div class="offcanvas-header d-md-none">
            <h5 class="offcanvas-title" id="sidebarLabel">{{ config('app.name', 'Laravel') }}</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-0">
        <div class="sidebar">
    @if(auth()->check())
        @php $role = auth()->user()->role; @endphp

        {{-- Admin Sidebar --}}
        @if($role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.courses.index') }}" class="{{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                <i class="fa fa-book me-2"></i> Manage Courses
            </a>
            <a href="{{ route('admin.students.index') }}" class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <i class="fa fa-user-graduate me-2"></i> Manage Students
            </a>
            <a href="{{ route('admin.tutors.index') }}" class="{{ request()->routeIs('admin.tutors.*') ? 'active' : '' }}">
                <i class="fa fa-chalkboard-teacher me-2"></i> Add Tutor
            </a>
            <a href="{{ route('admin.marketers.index') }}" class="{{ request()->routeIs('admin.marketers.*') ? 'active' : '' }}">
                <i class="fa fa-users me-2"></i> Marketers
            </a>

             <a href="{{ route('admin.marketers.pending') }}" class="{{ request()->routeIs('admin.marketers.pending') ? 'active' : '' }}">
                <i class="fa fa-user-clock me-2"></i> Approve Marketers
            </a>
            
            <a href="{{ route('admin.student-results.index') }}" class="{{ request()->routeIs('admin.student-results.*') ? 'active' : '' }}">
                <i class="fa fa-file-alt me-2"></i> View Results
            </a>

            
            <a href="{{ route('admin.students.pending') }}" class="{{ request()->routeIs('admin.students.pending') ? 'active' : '' }}">
                <i class="fa fa-user-clock me-2"></i> Pending Students
            </a>


            <a href="{{ route('admin.bank_account.index') }}" class="{{ request()->routeIs('admin.bank-account.index') ? 'active' : '' }}">
                <i class="fa fa-university me-2"></i> Bank Account
            </a>

        {{-- Tutor Sidebar --}}
        @elseif($role === 'tutor')
            <a href="{{ route('tutor.dashboard') }}" class="{{ request()->routeIs('tutor.dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="{{ route('tutor.students') }}" class="{{ request()->routeIs('tutor.students') ? 'active' : '' }}">
                <i class="fa fa-users me-2"></i> My Students
            </a>
            <a href="{{ route('tutor.materials') }}" class="{{ request()->routeIs('tutor.materials') ? 'active' : '' }}">
                <i class="fa fa-book me-2"></i> My Materials
            </a>
            <a href="{{ route('tutor.materials.create') }}" class="{{ request()->routeIs('tutor.materials.create') ? 'active' : '' }}">
                <i class="fa fa-plus me-2"></i> Add Material
            </a>
            @if(isset($material))
                <a href="{{ route('tutor.exams.create', ['material' => $material->id]) }}" class="btn btn-sm btn-primary">
                    Add Exam
                </a>
            @endif
            @if(isset($examId))
                <a href="{{ route('tutor.exams.questions.index', $examId) }}">
                    <i class="fa fa-question-circle me-2"></i> Exam Questions
                </a>
            @endif

        {{-- Student Sidebar --}}
        @elseif($role === 'student')
            <a href="#">Welcome, {{ auth()->user()->name }}</a>

        {{-- Marketer Sidebar --}}
        @elseif($role === 'marketer')
            <a href="{{ route('marketer.dashboard') }}" class="{{ request()->routeIs('marketer.dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="{{ route('marketer.referrals.index') }}" class="{{ request()->routeIs('marketer.referrals.index') ? 'active' : '' }}">
                <i class="fa fa-users me-2"></i> My Referrals
            </a>
            
        @endif

        {{-- Logout --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="mt-3 px-3">
            @csrf
            <button type="submit" class="btn btn-link text-white w-100 text-start">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    @endif
</div>

        

    </div>
    </div>

    <!-- Main Content -->
    <main class="content-area">
        @yield('content')
    </main>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
