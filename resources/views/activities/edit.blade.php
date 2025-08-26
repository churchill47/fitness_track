@extends('layouts.welcome_theme')

@section('title', 'Edit Activity')

@section('content')
<div class="card">
    <div class="card-header">Edit Activity</div>

    <div class="card-body">
        <form method="POST" action="{{ route('activities.update', $activity->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="activity_type">Activity Type</label>
                <select id="activity_type" class="form-control @error('activity_type') is-invalid @enderror" name="activity_type" required>
                    <option value="">Select Activity</option>
                    <option value="Running" {{ $activity->activity_type == 'Running' ? 'selected' : '' }}>Running</option>
                    <option value="Cycling" {{ $activity->activity_type == 'Cycling' ? 'selected' : '' }}>Cycling</option>
                    <option value="Swimming" {{ $activity->activity_type == 'Swimming' ? 'selected' : '' }}>Swimming</option>
                    <option value="Weightlifting" {{ $activity->activity_type == 'Weightlifting' ? 'selected' : '' }}>Weightlifting</option>
                    <option value="Yoga" {{ $activity->activity_type == 'Yoga' ? 'selected' : '' }}>Yoga</option>
                    <option value="Walking" {{ $activity->activity_type == 'Walking' ? 'selected' : '' }}>Walking</option>
                    <option value="Hiking" {{ $activity->activity_type == 'Hiking' ? 'selected' : '' }}>Hiking</option>
                    <option value="Other" {{ $activity->activity_type == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('activity_type')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="duration">Duration (minutes)</label>
                <input id="duration" type="number" class="form-control @error('duration') is-invalid @enderror" name="duration" value="{{ old('duration', $activity->duration) }}" required>
                @error('duration')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="activity_date">Date</label>
                <input id="activity_date" type="date" class="form-control @error('activity_date') is-invalid @enderror" name="activity_date" value="{{ old('activity_date', $activity->activity_date) }}" required>
                @error('activity_date')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes', $activity->notes) }}</textarea>
                @error('notes')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn-submit">
                    Update Activity
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
