@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow rounded-4 border-0">
                <div class="card-body p-4">

                    <h3 class="card-title mb-4 text-center text-primary fw-bold">
                        Upload Payment Proof
                    </h3>

                    {{-- Selected Course Info --}}
                    @if(isset($course))
                        <div class="mb-4">
                            <h5 class="text-dark fw-semibold">Selected Course Information</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>Title:</strong> {{ $course->title }}</li>
                                <li class="list-group-item"><strong>Description:</strong> {{ $course->description }}</li>
                                <li class="list-group-item"><strong>Duration:</strong> {{ $course->duration }}</li>
                                <li class="list-group-item"><strong>Price:</strong> ₦{{ number_format($course->price, 2) }}</li>
                            </ul>
                        </div>
                    @else
                        <div class="alert alert-warning">You have not selected a course yet.</div>
                    @endif

                    {{-- Admin Bank Accounts --}}
                    <div class="mb-4">
                        <h5 class="text-dark fw-semibold">Bank Account Details</h5>
                        <ul class="list-group">
                            @forelse ($bankAccounts as $account)
                                <li class="list-group-item d-flex flex-column gap-1">
                                    <span><i class="bi bi-bank2 text-primary me-1"></i>
                                        <strong>Bank:</strong> {{ $account->bank_name }}</span>
                                    <span><strong>Account Name:</strong> {{ $account->account_name }}</span>
                                    <span><strong>Account Number:</strong>
                                        <span class="badge bg-success fs-6">{{ $account->account_number }}</span>
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item text-danger">No account details available at the moment.</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Status Message --}}
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    {{-- Upload Form --}}
                    <form method="POST" action="{{ route('payment.submit') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="payment_proof" class="form-label fw-semibold">Upload Payment Proof <small class="text-muted">(JPEG, PNG, PDF)</small></label>
                            <input type="file" class="form-control" name="payment_proof" required>
                            @error('payment_proof')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="bi bi-upload me-1"></i> Submit Payment
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
