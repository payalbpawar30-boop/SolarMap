@extends('layouts.app')

@section('title', 'My Calculations - SolarMap')

@section('content')
<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-4">My Calculations</h1>

        <div class="table-responsive card shadow-sm border-0 p-3">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>City</th>
                        <th>Monthly Bill</th>
                        <th>System Size</th>
                        <th>Annual Savings</th>
                        <th>ROI</th>
                        <th>Payback</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($calculations as $c)
                    <tr>
                        <td>{{ $c->created_at->format('d M Y') }}</td>
                        <td>{{ $c->city->city_name }}</td>
                        <td>₹{{ number_format($c->monthly_bill) }}</td>
                        <td>{{ $c->system_size }} kW</td>
                        <td>₹{{ number_format($c->annual_savings) }}</td>
                        <td><span class="badge bg-success">{{ $c->roi }}%</span></td>
                        <td>{{ $c->payback_period }} yrs</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No calculations yet. <a href="{{ route('calculator.index') }}">Run one now</a>.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $calculations->links() }}</div>
    </div>
</section>
@endsection
