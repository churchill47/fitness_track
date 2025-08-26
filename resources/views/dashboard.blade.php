@extends('layouts.welcome_theme')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-header">Dashboard</div>

    <div class="card-body">
        @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-4">
            <h4 class="text-center mb-3">Activity Summary (Last 7 Days)</h4>
            <p class="text-center">Total minutes: <span class="stat-number">{{ $totalMinutes }}</span></p>
            <div class="text-center mt-4">
                <a href="{{ route('activities.create') }}" class="btn-primary">Log New Activity</a>
            </div>
        </div>

        <hr class="my-4" style="border-color: rgba(59, 130, 246, 0.3);">

        <div>
            <h4 class="text-center mb-3">Recent Activities</h4>
            @if($activities->isEmpty())
                <p class="text-center">No activities logged yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                        <thead>
                            <tr style="background-color: rgba(59, 130, 246, 0.2);">
                                <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(59, 130, 246, 0.3);">Date</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(59, 130, 246, 0.3);">Activity</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(59, 130, 246, 0.3);">Duration</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(59, 130, 246, 0.3);">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                                <tr style="border-bottom: 1px solid rgba(59, 130, 246, 0.1);">
                                    <td style="padding: 12px;">{{ $activity->activity_date}}</td>
                                    <td style="padding: 12px;">{{ $activity->activity_type }}</td>
                                    <td style="padding: 12px;">{{ $activity->duration }} minutes</td>
                                    <td style="padding: 12px;">
                                        <div class="btn-actions-group">
                                            <a href="{{ route('activities.edit', $activity->id) }}" class="btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; border-radius: 5px;">Edit</a>
                                            <form action="{{ route('activities.destroy', $activity->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-primary" style="padding: 5px 10px; font-size: 0.8rem; border-radius: 5px; background: linear-gradient(45deg, #dc3545, #c82333);" onclick="return confirm('Are you sure you want to delete this activity?');">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
