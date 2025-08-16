@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold text-primary">Tutor Dashboard</h2>
        <p class="text-muted">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</p>
    </div>

    <div class="row g-4">
        <!-- Students -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-people-fill display-6 text-primary me-3"></i>
                        <div>
                            <h5 class="card-title mb-0">Manage Students</h5>
                            <small class="text-muted">View & track your students</small>
                        </div>
                    </div>
                    <a href="{{ route('tutor.students') }}" class="btn btn-outline-primary w-100">View Students</a>
                </div>
            </div>
        </div>

        <!-- Materials -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-journals display-6 text-success me-3"></i>
                        <div>
                            <h5 class="card-title mb-0">Course Materials</h5>
                            <small class="text-muted">Add or edit resources</small>
                        </div>
                    </div>
                    <a href="{{ route('tutor.materials') }}" class="btn btn-outline-success w-100">Manage Materials</a>
                </div>
            </div>
        </div>

        <!-- Exams -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-clipboard-check display-6 text-danger me-3"></i>
                        <div>
                            <h5 class="card-title mb-0">Exams & Questions</h5>
                            <small class="text-muted">Create & manage exams</small>
                        </div>
                    </div>
                    <a href="{{ route('tutor.materials') }}" class="btn btn-outline-danger w-100">View Materials</a>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
