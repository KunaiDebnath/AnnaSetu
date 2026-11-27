
@extends('master')

@section('title', 'Dashboard')

@section('content')

    <div class="page-title">
        Good morning, {{ auth()->user()->name }}
    </div>

    <p class="page-subtitle">
        Here's how your food rescue efforts are making a difference.
    </p>

    <div class="card">
        <h3>Welcome to AnnaSetu</h3>
        <p>Your food rescue dashboard is ready.</p>
    </div>
    <div class="card">
    <h3>Active Organisation</h3>

    @if($activeOrganisation)
        <p>Name: {{ $activeOrganisation->name }}</p>
        <p>Type: {{ $activeOrganisation->type }}</p>
        <p>ID: {{ $activeOrganisation->id }}</p>
    @else
        <p>No organisation selected.</p>
    @endif
</div>

@endsection
