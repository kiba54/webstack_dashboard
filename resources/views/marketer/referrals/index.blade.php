@extends('layouts.app') {{-- or marketer.blade.php if you have a separate layout --}}

@section('title', 'My Referrals')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-primary fw-bold">👥 My Referrals</h2>

    @if($referrals->count())
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined On</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($referrals as $user)
                        <tr>
                            <td>{{ $loop->iteration + ($referrals->currentPage() - 1) * $referrals->perPage() }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->role === 'student' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $referrals->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-info text-center">
            💤 You haven't referred anyone yet.
        </div>
    @endif
</div>
@endsection
