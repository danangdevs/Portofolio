<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Contact;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'skills' => Skill::count(),
            'projects' => Project::count(),
            'messages' => Contact::count(),
            'unread_messages' => Contact::where('is_read', false)->count(),
        ];
        
        $profile = Profile::first();
        $recent_messages = Contact::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'profile', 'recent_messages'));
    }
}
