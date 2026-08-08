@extends('layouts.app')

@section('title', $installer->company_name . ' - SolarMap')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <h2 class="fw-bold">{{ $installer->company_name }}</h2>
                        <span class="badge bg-success fs-6"><i class="bi bi-star-fill"></i> {{ $installer->rating }}</span>
                    </div>
                    <p class="text-muted"><i class="bi bi-geo-alt-fill text-success"></i> {{ $installer->address }}, {{ $installer->city->city_name }}</p>
                    <p class="text-muted"><i class="bi bi-telephone-fill text-success"></i> {{ $installer->phone }}</p>
                    <p class="text-muted"><i class="bi bi-tag-fill text-success"></i> Starting price: ₹{{ number_format($installer->price) }}</p>
                    <hr>
                    <h5 class="fw-bold">About</h5>
                    <p>{{ $installer->description }}</p>
                    <a href="tel:{{ $installer->phone }}" class="btn btn-solar-cta"><i class="bi bi-telephone-fill"></i> Call Now</a>
                </div>
            </div>
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">More in {{ $installer->city->city_name }}</h5>
                @forelse($related as $r)
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="fw-bold">{{ $r->company_name }}</h6>
                            <p class="small text-muted mb-1"><i class="bi bi-star-fill text-warning"></i> {{ $r->rating }}</p>
                            <a href="{{ route('installers.show', $r) }}" class="btn btn-sm btn-outline-success w-100">View</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">No other installers in this city yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
