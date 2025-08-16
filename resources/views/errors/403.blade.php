@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1 class="display-4">403</h1>
    <p class="lead">You are not authorized to access this page.</p>
    <a href="{{ url()->previous() }}" class="btn btn-primary">Go Back</a>
</div>
@endsection
