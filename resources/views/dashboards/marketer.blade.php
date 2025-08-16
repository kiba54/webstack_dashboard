@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 text-primary fw-bold">Welcome, {{ auth()->user()->name }} 👋</h2>

    {{-- Referral Link --}}
    <div class="card mb-4 shadow-sm border-primary">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Your Referral Link</h5>
        </div>
        <div class="card-body">
            <input type="text" class="form-control form-control-lg text-primary fw-semibold" value="{{ $referralLink }}" readonly onclick="this.select();" />
            <small class="text-muted mt-2 d-block">Click the link to select and copy easily.</small>
        </div>
    </div>

    {{-- Total Referrals --}}
    <div class="card mb-4 shadow-sm border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Total People You Referred</h5>
        </div>
        <div class="card-body text-center">
            <p class="display-1 fw-bold text-success mb-0">{{ $referralsCount }}</p>
        </div>
    </div>

    {{-- Referred Users List --}}
    @if($referralsCount > 0)
    <div class="card shadow-sm border-info">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Referred Users</h5>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                @foreach($referrals as $ref)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Name:</strong> {{ $ref->name }}<br>
                            <small class="text-muted"><strong>Email:</strong> {{ $ref->email }}</small>
                        </div>
                        <span class="badge bg-primary rounded-pill">Referred</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    @else
    <div class="alert alert-warning mt-4" role="alert">
        You have not referred anyone yet. Start sharing your referral link!
    </div>
    @endif

</div>
@endsection
