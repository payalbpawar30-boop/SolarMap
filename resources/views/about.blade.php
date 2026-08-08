@extends('layouts.app')

@section('title', 'About SolarMap')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">About <span class="text-success">SolarMap</span></h1>
            <p class="text-muted lead">Empowering homeowners to make confident solar decisions.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <i class="bi bi-bullseye fs-1 text-success mb-3"></i>
                    <h5 class="fw-bold">Our Mission</h5>
                    <p class="text-muted small">Make rooftop solar adoption transparent, data-driven, and accessible to every household.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <i class="bi bi-eye fs-1 text-success mb-3"></i>
                    <h5 class="fw-bold">Our Vision</h5>
                    <p class="text-muted small">A future powered by clean, renewable rooftop energy in every city we serve.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4 text-center">
                    <i class="bi bi-heart fs-1 text-success mb-3"></i>
                    <h5 class="fw-bold">Our Values</h5>
                    <p class="text-muted small">Transparency, sustainability, and putting the homeowner's ROI first.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
