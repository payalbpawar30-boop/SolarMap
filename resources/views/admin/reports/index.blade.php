@extends('layouts.admin')
@section('title', 'Calculator Reports - SolarMap')
@section('page-title', 'Calculator Reports')

@section('content')
<div class="card shadow-sm border-0 p-3">
    <table class="table align-middle">
        <thead>
        <tr>
            <th>User</th><th>City</th><th>Monthly Bill</th><th>System Size</th>
            <th>Installation Cost</th><th>Annual Savings</th><th>ROI</th><th>Payback</th><th>Date</th>
        </tr>
        </thead>
        <tbody>
        @forelse($calculations as $c)
            <tr>
                <td>{{ $c->user->name ?? 'Guest' }}</td>
                <td>{{ $c->city->city_name }}</td>
                <td>₹{{ number_format($c->monthly_bill) }}</td>
                <td>{{ $c->system_size }} kW</td>
                <td>₹{{ number_format($c->installation_cost) }}</td>
                <td>₹{{ number_format($c->annual_savings) }}</td>
                <td><span class="badge bg-success">{{ $c->roi }}%</span></td>
                <td>{{ $c->payback_period }} yrs</td>
                <td>{{ $c->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted">No calculation reports yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $calculations->links() }}</div>
@endsection
