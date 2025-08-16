@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3">Pending Marketers</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($pendingMarketers->isEmpty())
        <div class="alert alert-info">No marketers awaiting approval.</div>
    @else
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Approve</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendingMarketers as $marketer)
                    <tr>
                        <td>{{ $marketer->name }}</td>
                        <td>{{ $marketer->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.approve.marketer', $marketer->id) }}">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-success btn-sm">Approve</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
