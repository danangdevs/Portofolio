<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with all portfolio data.
     */
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::orderBy('sort_order')->get();
        $projects = Project::orderBy('sort_order')->get();
        
        return view('home', compact('profile', 'skills', 'projects'));
    }
}
