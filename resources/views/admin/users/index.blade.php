@extends('layouts.admin')
@section('title', 'Manage Users - SolarMap')
@section('page-title', 'Registered Users')

@section('content')
<div class="card shadow-sm border-0 p-3">
    <table class="table align-middle">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Calculations</th><th>Joined</th></tr></thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{!! $user->isAdmin() ? '<span class="badge bg-success">Admin</span>' : '<span class="badge bg-secondary">User</span>' !!}</td>
                <td>{{ $user->calculations_count }}</td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">No users found.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
