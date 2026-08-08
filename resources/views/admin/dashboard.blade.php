@extends('layouts.admin')

@section('title', 'Admin Dashboard - SolarMap')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3 col-6">
        <div class="admin-stat-card bg-success-subtle">
            <i class="bi bi-people-fill text-success"></i>
            <h3>{{ $totalUsers }}</h3>
            <small>Total Users</small>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-stat-card bg-warning-subtle">
            <i class="bi bi-calculator-fill text-warning"></i>
            <h3>{{ $totalCalculations }}</h3>
            <small>Total Calculations</small>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-stat-card bg-info-subtle">
            <i class="bi bi-buildings-fill text-info"></i>
            <h3>{{ $totalInstallers }}</h3>
            <small>Total Installers</small>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="admin-stat-card bg-primary-subtle">
            <i class="bi bi-graph-up text-primary"></i>
            <h3>{{ $recentActivities->count() }}</h3>
            <small>Recent Activities</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 p-4">
            <h6 class="fw-bold mb-3">Calculations Over Time</h6>
            <canvas id="statsChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 p-4">
            <h6 class="fw-bold mb-3">Recent Users</h6>
            <ul class="list-group list-group-flush">
                @forelse($recentUsers as $u)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $u->name }}</span>
                        <small class="text-muted">{{ $u->created_at->diffForHumans() }}</small>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No users yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 p-4 mt-4">
    <h6 class="fw-bold mb-3">Recent Calculation Activity</h6>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>User</th><th>City</th><th>System Size</th><th>ROI</th><th>Date</th></tr></thead>
            <tbody>
            @forelse($recentActivities as $a)
                <tr>
                    <td>{{ $a->user->name ?? 'Guest' }}</td>
                    <td>{{ $a->city->city_name }}</td>
                    <td>{{ $a->system_size }} kW</td>
                    <td><span class="badge bg-success">{{ $a->roi }}%</span></td>
                    <td>{{ $a->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">No activity yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('statsChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($monthlyStats->pluck('month')) !!},
        datasets: [{
            label: 'Calculations',
            data: {!! json_encode($monthlyStats->pluck('total')) !!},
            backgroundColor: '#1f9d55'
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endpush
