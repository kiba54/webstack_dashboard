@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Manage Bank Account</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

 <form action="{{ route('admin.bank_account.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Bank Name</label>
            <input type="text" class="form-control" name="bank_name" value="{{ old('bank_name', $account->bank_name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label>Account Name</label>
            <input type="text" class="form-control" name="account_name" value="{{ old('account_name', $account->account_name ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label>Account Number</label>
            <input type="text" class="form-control" name="account_number" value="{{ old('account_number', $account->account_number ?? '') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Account Details</button>
    </form>
</div>
@endsection
