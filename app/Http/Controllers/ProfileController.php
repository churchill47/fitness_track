<?php
// app/Http/Controllers/ProfileController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function create()
    {
        return view('profile.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'gender' => 'required|string|in:male,female,other',
            'height' => 'required|numeric|min:30|max:300', // cm
            'weight' => 'required|numeric|min:10|max:500', // kg
        ]);

        UserProfile::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'height' => $request->height,
            'weight' => $request->weight,
        ]);

        return redirect()->route('dashboard')->with('success', 'Profile created successfully!');
    }
}