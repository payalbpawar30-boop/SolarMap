@extends('layouts.app')

@section('title', 'Your Solar ROI Report - SolarMap')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Your Solar <span class="text-success">ROI Report</span></h1>
            <p class="text-muted">Based on your inputs for {{ $calculation->city->city_name }}</p>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100 text-center p-4">
                    <h6 class="text-muted mb-3">Solar Savings Score</h6>
                    <div id="gaugeWrapper" class="mx-auto" style="max-width:220px;">
                        <svg viewBox="0 0 200 200" id="savingsGauge">
                            <circle cx="100" cy="100" r="85" fill="none" stroke="#e6f4ea" stroke-width="18"/>
                            <circle cx="100" cy="100" r="85" fill="none" stroke="#1f9d55" stroke-width="18"
                                    stroke-linecap="round" transform="rotate(-90 100 100)"
                                    id="gaugeArc" stroke-dasharray="534" stroke-dashoffset="534"/>
                            <text x="100" y="95" text-anchor="middle" font-size="34" font-weight="700" fill="#0b3d2e" id="gaugeText">0%</text>
                            <text x="100" y="120" text-anchor="middle" font-size="12" fill="#6c757d">ROI (20 yrs)</text>
                        </svg>
                    </div>
                    <p class="small text-muted mt-2">Payback in <strong>{{ $calculation->payback_period }}</strong> years</p>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-3 h-100">
                    <div class="col-sm-6 col-lg-4">
                        <div class="result-stat-card">
                            <i class="bi bi-cpu"></i>
                            <h5>{{ $calculation->system_size }} kW</h5>
                            <small>Recommended Capacity</small>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="result-stat-card">
                            <i class="bi bi-currency-rupee"></i>
                            <h5>₹{{ number_format($calculation->installation_cost) }}</h5>
                            <small>Installation Cost</small>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="result-stat-card">
                            <i class="bi bi-graph-up-arrow"></i>
                            <h5>₹{{ number_format($calculation->annual_savings) }}</h5>
                            <small>Annual Savings</small>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="result-stat-card">
                            <i class="bi bi-cash-stack"></i>
                            <h5>₹{{ number_format($calculation->monthly_savings) }}</h5>
                            <small>Monthly Savings</small>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="result-stat-card">
                            <i class="bi bi-tree-fill"></i>
                            <h5>{{ number_format($calculation->co2_reduction) }} kg</h5>
                            <small>CO₂ Reduction / yr</small>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="result-stat-card">
                            <i class="bi bi-clock-history"></i>
                            <h5>{{ $calculation->payback_period }} yrs</h5>
                            <small>Payback Period</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-success"></i> Investment vs. Savings (20 Years)</h5>
            <canvas id="savingsChart" height="100"></canvas>
        </div>

        <div class="card shadow-sm border-0 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-envelope-fill text-success"></i> Email This Report</h5>
            <form action="{{ route('calculator.email', $calculation) }}" method="POST" class="row g-2">
                @csrf
                <div class="col-md-9">
                    <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-success w-100">Send Report</button>
                </div>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('installers.index', ['city_id' => $calculation->city_id]) }}" class="btn btn-solar-cta btn-lg">
                <i class="bi bi-geo-alt-fill"></i> Find Installers in {{ $calculation->city->city_name }}
            </a>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ---- Animated Gauge ----
    const roi = Math.max(0, Math.min({{ $calculation->roi }}, 200)); // cap display at 200%
    const percentOfCircle = Math.min(roi / 200, 1); // scale relative to 200% max
    const circumference = 2 * Math.PI * 85;
    const arc = document.getElementById('gaugeArc');
    const text = document.getElementById('gaugeText');
    arc.style.strokeDasharray = circumference;
    arc.style.strokeDashoffset = circumference;
    arc.style.transition = 'stroke-dashoffset 1.5s ease-out';

    setTimeout(() => {
        arc.style.strokeDashoffset = circumference - (percentOfCircle * circumference);
    }, 200);

    let current = 0;
    const target = {{ $calculation->roi }};
    const step = target / 60;
    const counter = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(counter);
        }
        text.textContent = current.toFixed(0) + '%';
    }, 20);

    // ---- Savings Chart ----
    const ctx = document.getElementById('savingsChart').getContext('2d');
    const years = Array.from({length: 21}, (_, i) => 'Yr ' + i);
    const investment = {{ $calculation->installation_cost }};
    const annualSavings = {{ $calculation->annual_savings }};
    const cumulativeSavings = years.map((_, i) => Math.round(annualSavings * i));
    const investmentLine = years.map(() => investment);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: years,
            datasets: [
                {
                    label: 'Cumulative Savings (₹)',
                    data: cumulativeSavings,
                    borderColor: '#1f9d55',
                    backgroundColor: 'rgba(31,157,85,0.15)',
                    fill: true,
                    tension: 0.3,
                },
                {
                    label: 'Investment (₹)',
                    data: investmentLine,
                    borderColor: '#ff8c42',
                    borderDash: [6, 4],
                    fill: false,
                    pointRadius: 0,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
});
</script>
@endpush
@endsection
