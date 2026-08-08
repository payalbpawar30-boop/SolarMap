@extends('layouts.admin')
@section('title', 'Add City - SolarMap')
@section('page-title', 'Add City')

@section('content')
<div class="card shadow-sm border-0 p-4 col-lg-6">
    <form method="POST" action="{{ route('admin.cities.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">City Name</label>
            <input type="text" name="city_name" class="form-control @error('city_name') is-invalid @enderror" value="{{ old('city_name') }}" required>
            @error('city_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Average Sunlight (hours/day)</label>
            <input type="number" step="0.01" name="average_sunlight" class="form-control @error('average_sunlight') is-invalid @enderror" value="{{ old('average_sunlight', 5.5) }}" required>
            @error('average_sunlight') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-solar-cta">Save City</button>
        <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div>
@endsection
