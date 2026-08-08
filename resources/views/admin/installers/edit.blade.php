@extends('layouts.admin')
@section('title', 'Edit Installer - SolarMap')
@section('page-title', 'Edit Installer')

@section('content')
<div class="card shadow-sm border-0 p-4 col-lg-7">
    <form method="POST" action="{{ route('admin.installers.update', $installer) }}">
        @csrf @method('PUT')
        @include('admin.installers._form')
        <button type="submit" class="btn btn-solar-cta">Update Installer</button>
        <a href="{{ route('admin.installers.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div>
@endsection
