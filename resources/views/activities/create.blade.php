@extends('layouts.welcome_theme')

@section('title', 'Log New Activity')

@section('content')
<div class="card">
    <div class="card-header">Log New Activity</div>

    <div class="card-body">
        <form method="POST" action="{{ route('activities.store') }}">
            @csrf

            <div class="form-group">
                <label for="activity_type">Activity Type</label>
                <select id="activity_type" class="form-control @error('activity_type') is-invalid @enderror" name="activity_type" required>
                    <option value="">Select Activity</option>
                    <option value="Running">Running</option>
                    <option value="Cycling">Cycling</option>
                    <option value="Swimming">Swimming</option>
                    <option value="Weightlifting">Weightlifting</option>
                    <option value="Yoga">Yoga</option>
                    <option value="Walking">Walking</option>
                    <option value="Hiking">Hiking</option>
                    <option value="Other">Other</option>
                </select>
                @error('activity_type')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="duration">Duration (minutes)</label>
                <input id="duration" type="number" class="form-control @error('duration') is-invalid @enderror" name="duration" required>
                @error('duration')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="activity_date">Date</label>
                <input id="activity_date" type="date" class="form-control @error('activity_date') is-invalid @enderror" name="activity_date" required>
                @error('activity_date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3"></textarea>
                @error('notes')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">
                    Log Activity
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
