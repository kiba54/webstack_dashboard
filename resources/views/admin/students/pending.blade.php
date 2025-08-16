@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Pending Students for Approval</h3>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- List Students --}}
    @forelse($students as $student)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $student->name }} ({{ $student->email }})</h5>

                {{-- Payment Proof --}}
                @if($student->payment_proof)
                    <a href="{{ asset('storage/' . $student->payment_proof) }}"
                       class="btn btn-sm btn-primary mb-2"
                       target="_blank">
                        View Payment Proof
                    </a>

                    {{-- Image Preview --}}
                    @if(Str::endsWith($student->payment_proof, ['.jpg', '.jpeg', '.png']))
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $student->payment_proof) }}"
                                 alt="Proof of Payment"
                                 style="max-width: 300px;"
                                 class="img-thumbnail">
                        </div>
                    @endif
                @else
                    <p class="text-danger">No payment proof uploaded.</p>
                @endif

                {{-- Approve Button --}}
                <form method="POST" action="{{ route('admin.students.approve', $student->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-success">Approve</button>
                </form>
            </div>
        </div>
    @empty
        <div class="alert alert-info">No pending students at the moment.</div>
    @endforelse
</div>
@endsection
