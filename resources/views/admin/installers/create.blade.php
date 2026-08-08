@extends('layouts.admin')
@section('title', 'Add Installer - SolarMap')
@section('page-title', 'Add Installer')

@section('content')
<div class="card shadow-sm border-0 p-4 col-lg-7">
    <form method="POST" action="{{ route('admin.installers.store') }}">
        @csrf
        @include('admin.installers._form')
        <button type="submit" class="btn btn-solar-cta">Save Installer</button>
        <a href="{{ route('admin.installers.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div>
@endsection
