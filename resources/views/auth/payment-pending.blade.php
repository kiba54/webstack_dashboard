@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Upload Your Payment Proof</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <form action="{{ route('student.uploadPayment') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
            <label for="payment_proof">Select payment proof (JPG, PNG, or PDF)</label>
            <input type="file" name="payment_proof" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload Proof</button>
    </form>
</div>
@endsection
