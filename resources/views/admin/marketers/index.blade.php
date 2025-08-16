<!-- resources/views/admin/marketers/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Marketers List</h2>

    <a href="{{ route('admin.marketers.create') }}" class="btn btn-primary mb-3">Add New Marketer</a>


    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Referral Code</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($marketers as $marketer)
            <tr>
                <td>{{ $marketer->name }}</td>
                <td>{{ $marketer->email }}</td>
                <td>{{ $marketer->referral_code }}</td>
                <td>
                    <form action="{{ route('admin.marketers.destroy', $marketer->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
