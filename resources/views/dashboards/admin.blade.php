@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="row text-white">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary">
                <div class="card-body">
                    <h5>Total Students</h5>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success">
                <div class="card-body">
                    <h5>Total Tutors</h5>
                    <h2>{{ $totalTutors }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-info">
                <div class="card-body">
                    <h5>Total Marketers</h5>
                    <h2>{{ $totalMarketers }}</h2>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <h3 class="mt-4">Marketers & Referrals</h3>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Referral Code</th>
                    <th>Referred Students</th>
                </tr>
            </thead>
            <tbody>
                @foreach($marketers as $marketer)
                    <tr>
                        <td>{{ $marketer->name }}</td>
                        <td>{{ $marketer->referral_code }}</td>
                        <td>
                            @if($marketer->referrals->isEmpty())
                                <span class="text-muted">No referrals</span>
                            @else
                                <ul>
                                    @foreach($marketer->referrals as $student)
                                        <li>{{ $student->name }} </li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
