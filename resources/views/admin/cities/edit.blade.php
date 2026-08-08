@extends('layouts.admin')
@section('title', 'Edit City - SolarMap')
@section('page-title', 'Edit City')

@section('content')
<div class="card shadow-sm border-0 p-4 col-lg-6">
    <form method="POST" action="{{ route('admin.cities.update', $city) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">City Name</label>
            <input type="text" name="city_name" class="form-control" value="{{ old('city_name', $city->city_name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Average Sunlight (hours/day)</label>
            <input type="number" step="0.01" name="average_sunlight" class="form-control" value="{{ old('average_sunlight', $city->average_sunlight) }}" required>
        </div>
        <button type="submit" class="btn btn-solar-cta">Update City</button>
        <a href="{{ route('admin.cities.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div>
@endsection
