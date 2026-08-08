@extends('layouts.admin')
@section('title', 'Manage Cities - SolarMap')
@section('page-title', 'Manage Cities')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.cities.create') }}" class="btn btn-solar-cta"><i class="bi bi-plus-circle"></i> Add City</a>
</div>
<div class="card shadow-sm border-0 p-3">
    <table class="table align-middle">
        <thead><tr><th>City</th><th>Avg. Sunlight (hrs/day)</th><th>Installers</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($cities as $city)
            <tr>
                <td>{{ $city->city_name }}</td>
                <td>{{ $city->average_sunlight }}</td>
                <td>{{ $city->installers_count }}</td>
                <td>
                    <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this city?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">No cities added yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $cities->links() }}</div>
@endsection
