@extends('layouts.welcome_theme')

@section('title', 'Home')

@section('content')
<div class="card">
    <div class="card-header">{{ __('Dashboard') }}</div>

    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <h2 class="text-center mb-4">{{ __('You are logged in!') }}</h2>
        <p class="text-center">Welcome to your FitPulse dashboard. Explore your fitness journey!</p>
        <div class="text-center mt-4">
            <a href="{{ url('/dashboard') }}" class="btn-primary">Go to Dashboard</a>
        </div>
    </div>
</div>
@endsection