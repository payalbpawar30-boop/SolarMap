@extends('layouts.admin')
@section('title', 'Manage Installers - SolarMap')
@section('page-title', 'Manage Installers')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.installers.create') }}" class="btn btn-solar-cta"><i class="bi bi-plus-circle"></i> Add Installer</a>
</div>
<div class="card shadow-sm border-0 p-3">
    <table class="table align-middle">
        <thead><tr><th>Company</th><th>City</th><th>Phone</th><th>Rating</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($installers as $installer)
            <tr>
                <td>{{ $installer->company_name }}</td>
                <td>{{ $installer->city->city_name }}</td>
                <td>{{ $installer->phone }}</td>
                <td><i class="bi bi-star-fill text-warning"></i> {{ $installer->rating }}</td>
                <td>₹{{ number_format($installer->price) }}</td>
                <td>
                    <a href="{{ route('admin.installers.edit', $installer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.installers.destroy', $installer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this installer?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No installers added yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $installers->links() }}</div>
@endsection
