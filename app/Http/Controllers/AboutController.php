<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TeamMember;
use App\Models\Testimonial;

class AboutController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::all();
        $testimonials = Testimonial::all();
        return view('about', compact('teamMembers', 'testimonials'));
    }
}
