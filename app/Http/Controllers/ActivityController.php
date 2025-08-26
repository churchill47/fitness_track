<?php
// app/Http/Controllers/ActivityController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::where('user_id', Auth::id())
            ->orderBy('activity_date', 'desc')
            ->get();
            
        $totalMinutes = Activity::where('user_id', Auth::id())
            ->where('activity_date', '>=', now()->subDays(7))
            ->sum('duration');
            
        return view('dashboard', compact('activities', 'totalMinutes'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'activity_type' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'activity_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Activity::create([
            'user_id' => Auth::id(),
            'activity_type' => $request->activity_type,
            'duration' => $request->duration,
            'activity_date' => $request->activity_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('dashboard')->with('success', 'Activity logged successfully!');
    }

    public function edit(Activity $activity)
    {
        $this->authorize('update', $activity); // Authorization check
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorize('update', $activity); // Authorization check

        $request->validate([
            'activity_type' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'activity_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $activity->update([
            'activity_type' => $request->activity_type,
            'duration' => $request->duration,
            'activity_date' => $request->activity_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('dashboard')->with('success', 'Activity updated successfully!');
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity); // Authorization check
        $activity->delete();
        return redirect()->route('dashboard')->with('success', 'Activity deleted successfully!');
    }
}