@extends('layouts.welcome_theme')

@section('title', 'Complete Your Profile')

@section('content')
<div class="card">
    <div class="card-header">Complete Your Profile</div>

    <div class="card-body">
        <form method="POST" action="{{ route('profile.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" required autocomplete="name" autofocus>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="age">Age</label>
                <input id="age" type="number" class="form-control @error('age') is-invalid @enderror" name="age" required>
                @error('age')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" class="form-control @error('gender') is-invalid @enderror" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                @error('gender')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="height">Height (cm)</label>
                <input id="height" type="number" step="0.1" class="form-control @error('height') is-invalid @enderror" name="height" required>
                @error('height')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="weight">Weight (kg)</label>
                <input id="weight" type="number" step="0.1" class="form-control @error('weight') is-invalid @enderror" name="weight" required>
                @error('weight')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">
                    Save Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
