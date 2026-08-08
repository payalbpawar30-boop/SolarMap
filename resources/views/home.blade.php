@extends('layouts.app')

@section('title', 'SolarMap - Rooftop Solar ROI Calculator & Installer Finder')

@section('content')

<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge hero-badge mb-3"><i class="bi bi-leaf-fill"></i> 100% Clean Energy</span>
                <h1 class="display-4 fw-bold text-white mb-3">
                    Switch to Solar. <br> Save Money & the <span class="text-warning">Planet</span>.
                </h1>
                <p class="lead text-light-emphasis mb-4">
                    Calculate your rooftop solar savings, estimate your ROI, and find trusted certified installers near you — all in one place.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('calculator.index') }}" class="btn btn-solar-cta btn-lg">
                        <i class="bi bi-calculator-fill"></i> Calculate My Savings
                    </a>
                    <a href="{{ route('installers.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-geo-alt-fill"></i> Find Installers
                    </a>
                </div>
                <div class="row mt-5 text-white">
                    <div class="col-4">
                        <h3 class="fw-bold mb-0">{{ $citiesCount }}+</h3>
                        <small class="text-light-emphasis">Cities Covered</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0">{{ $installersCount }}+</h3>
                        <small class="text-light-emphasis">Verified Installers</small>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold mb-0">25yrs</h3>
                        <small class="text-light-emphasis">Panel Lifespan</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <div class="hero-illustration mx-auto">
                    <svg viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg" class="w-100">
                        <circle cx="400" cy="80" r="45" fill="#ffd166"/>
                        <g stroke="#ffd166" stroke-width="4" stroke-linecap="round">
                            <line x1="400" y1="10" x2="400" y2="0"/>
                            <line x1="460" y1="40" x2="470" y2="30"/>
                            <line x1="470" y1="130" x2="480" y2="140"/>
                        </g>
                        <rect x="60" y="230" width="260" height="14" rx="4" fill="#0b3d2e"/>
                        <g>
                            <rect x="70" y="170" width="55" height="55" fill="#1b6b45" stroke="#0b3d2e" stroke-width="2"/>
                            <rect x="130" y="170" width="55" height="55" fill="#1f7a4f" stroke="#0b3d2e" stroke-width="2"/>
                            <rect x="190" y="170" width="55" height="55" fill="#1b6b45" stroke="#0b3d2e" stroke-width="2"/>
                            <rect x="250" y="170" width="55" height="55" fill="#1f7a4f" stroke="#0b3d2e" stroke-width="2"/>
                        </g>
                        <polygon points="60,170 190,90 320,170" fill="#134e2f"/>
                        <rect x="150" y="240" width="80" height="90" fill="#eaf6ee"/>
                        <rect x="175" y="280" width="30" height="50" fill="#0b3d2e"/>
                        <path d="M340 330 q40 -60 90 0" stroke="#7be09b" stroke-width="6" fill="none"/>
                        <path d="M20 330 q40 -60 90 0" stroke="#7be09b" stroke-width="6" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave"></div>
</section>

<section class="container my-5 py-4">
    <div class="row text-center g-4">
        <div class="col-md-3 col-6">
            <div class="feature-icon-circle mx-auto mb-3"><i class="bi bi-cash-coin"></i></div>
            <h6 class="fw-bold">Save on Bills</h6>
            <p class="small text-muted">Cut your electricity costs significantly every month.</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-icon-circle mx-auto mb-3"><i class="bi bi-graph-up-arrow"></i></div>
            <h6 class="fw-bold">Track ROI</h6>
            <p class="small text-muted">See exactly when your solar investment pays off.</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-icon-circle mx-auto mb-3"><i class="bi bi-cloud-sun-fill"></i></div>
            <h6 class="fw-bold">Reduce CO₂</h6>
            <p class="small text-muted">Shrink your carbon footprint with clean energy.</p>
        </div>
        <div class="col-md-3 col-6">
            <div class="feature-icon-circle mx-auto mb-3"><i class="bi bi-patch-check-fill"></i></div>
            <h6 class="fw-bold">Verified Installers</h6>
            <p class="small text-muted">Connect with rated, trusted local professionals.</p>
        </div>
    </div>
</section>

<section class="about-section py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">About <span class="text-success">SolarMap</span></h2>
                <p class="text-muted">
                    SolarMap is a rooftop solar planning platform built to make the switch to renewable
                    energy simple and transparent. We combine an intelligent ROI calculator with a
                    network of verified installers so you can make a confident, data-backed decision.
                </p>
                <ul class="list-unstyled mt-3">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Instant, accurate savings estimates</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>City-specific sunlight data</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Curated list of top-rated installers</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Free email reports for your records</li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-outline-success mt-2">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 p-4 stat-card">
                    <div class="row text-center g-4">
                        <div class="col-6">
                            <i class="bi bi-buildings fs-1 text-success"></i>
                            <h4 class="fw-bold mt-2">{{ $installersCount }}</h4>
                            <small class="text-muted">Installers Listed</small>
                        </div>
                        <div class="col-6">
                            <i class="bi bi-signpost-2 fs-1 text-success"></i>
                            <h4 class="fw-bold mt-2">{{ $citiesCount }}</h4>
                            <small class="text-muted">Cities Supported</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($featuredInstallers->count())
<section class="container py-5">
    <h2 class="fw-bold text-center mb-4">Top Rated Installers</h2>
    <div class="row g-4">
        @foreach($featuredInstallers as $installer)
            <div class="col-md-4">
                <div class="card installer-card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="card-title fw-bold">{{ $installer->company_name }}</h5>
                            <span class="badge bg-success"><i class="bi bi-star-fill"></i> {{ $installer->rating }}</span>
                        </div>
                        <p class="text-muted small mb-1"><i class="bi bi-geo-alt"></i> {{ $installer->city->city_name }}</p>
                        <p class="text-muted small mb-3"><i class="bi bi-telephone"></i> {{ $installer->phone }}</p>
                        <a href="{{ route('installers.show', $installer) }}" class="btn btn-sm btn-outline-success w-100">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="cta-section text-center py-5">
    <div class="container">
        <h2 class="fw-bold text-white mb-3">Ready to Go Solar?</h2>
        <p class="text-light-emphasis mb-4">Get your personalized ROI report in under a minute.</p>
        <a href="{{ route('calculator.index') }}" class="btn btn-warning btn-lg fw-bold">
            <i class="bi bi-lightning-charge-fill"></i> Start Free Calculation
        </a>
    </div>
</section>

@endsection
