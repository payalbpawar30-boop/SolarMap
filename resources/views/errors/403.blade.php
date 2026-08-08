@extends('layouts.app')
@section('title', 'Access Denied')
@section('content')
<div class="container py-5 text-center">
    <i class="bi bi-shield-lock display-1 text-danger"></i>
    <h2 class="fw-bold mt-3">403 - Access Denied</h2>
    <p class="text-muted">You do not have permission to access this page.</p>
    <a href="{{ route('home') }}" class="btn btn-solar-cta">Back to Home</a>
</div>
@endsection
