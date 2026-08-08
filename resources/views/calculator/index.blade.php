@extends('layouts.app')

@section('title', 'Solar ROI Calculator - SolarMap')

@section('content')
<section class="py-5 calc-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="fw-bold">Solar ROI <span class="text-success">Calculator</span></h1>
                    <p class="text-muted">Enter your details below to estimate your solar savings and payback period.</p>
                </div>

                <div class="card shadow-lg border-0 p-4 p-md-5 calc-card">
                    <form action="{{ route('calculator.calculate') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-geo-alt-fill text-success"></i> City</label>
                            <select name="city_id" class="form-select" required>
                                <option value="" disabled selected>Select your city</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>
                                        {{ $city->city_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-cash-coin text-success"></i> Monthly Electricity Bill (₹)</label>
                            <input type="number" step="0.01" name="monthly_bill" class="form-control" placeholder="e.g. 3500" value="{{ old('monthly_bill') }}" required>
                            @error('monthly_bill') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-bounding-box text-success"></i> Roof Area (sq. ft.)</label>
                            <input type="number" step="0.01" name="roof_area" class="form-control" placeholder="e.g. 800" value="{{ old('roof_area') }}" required>
                            @error('roof_area') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-lightning-charge-fill text-success"></i> Electricity Rate (₹/unit)</label>
                            <input type="number" step="0.01" name="electricity_rate" class="form-control" placeholder="e.g. 8.5" value="{{ old('electricity_rate', 8) }}" required>
                            @error('electricity_rate') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-speedometer2 text-success"></i> Panel Efficiency (%)</label>
                            <input type="number" step="0.01" name="panel_efficiency" class="form-control" placeholder="e.g. 20" value="{{ old('panel_efficiency', 20) }}" required>
                            @error('panel_efficiency') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="bi bi-envelope-fill text-success"></i> Email (optional, for report)</label>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email', auth()->user()->email ?? '') }}">
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-solar-cta btn-lg w-100">
                                <i class="bi bi-calculator-fill"></i> Calculate My Savings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
