@extends('layouts.app')

@section('title', 'Find Solar Installers - SolarMap')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Find Solar <span class="text-success">Installers</span></h1>
            <p class="text-muted">Browse verified, top-rated rooftop solar installers near you.</p>
        </div>

        <div class="card shadow-sm border-0 p-3 mb-4">
            <form method="GET" action="{{ route('installers.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Search by Company</label>
                    <input type="text" name="q" class="form-control" placeholder="e.g. GreenVolt" value="{{ request('q') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">City</label>
                    <select name="city_id" class="form-select">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ request('city_id') == $city->id ? 'selected' : '' }}>{{ $city->city_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Min Rating</label>
                    <select name="rating" class="form-select">
                        <option value="">Any</option>
                        @foreach([4.5, 4, 3.5, 3] as $r)
                            <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>{{ $r }}+</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Max Price (₹)</label>
                    <input type="number" name="price" class="form-control" placeholder="e.g. 60000" value="{{ request('price') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>

        <div class="row g-4">
            @forelse($installers as $installer)
                <div class="col-md-4">
                    <div class="card installer-card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold">{{ $installer->company_name }}</h5>
                                <span class="badge bg-success"><i class="bi bi-star-fill"></i> {{ $installer->rating }}</span>
                            </div>
                            <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> {{ $installer->address }}, {{ $installer->city->city_name }}</p>
                            <p class="text-muted small mb-1"><i class="bi bi-telephone"></i> {{ $installer->phone }}</p>
                            <p class="text-muted small mb-3"><i class="bi bi-tag"></i> Starting at ₹{{ number_format($installer->price) }}</p>
                            <a href="{{ route('installers.show', $installer) }}" class="btn btn-sm btn-outline-success w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-emoji-frown fs-1"></i>
                    <p class="mt-3">No installers found matching your filters.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $installers->links() }}</div>
    </div>
</section>
@endsection
