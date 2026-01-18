<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    /**
     * Display a listing of skills.
     */
    public function index()
    {
        $skills = Skill::orderBy('sort_order')->get();
        return view('admin.skills.index', compact('skills'));
    }
    
    /**
     * Show the form for creating a new skill.
     */
    public function create()
    {
        return view('admin.skills.create');
    }
    
    /**
     * Store a newly created skill.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);
        
        $validated['sort_order'] = $validated['sort_order'] ?? Skill::max('sort_order') + 1;
        
        Skill::create($validated);
        
        return redirect()->route('admin.skills.index')->with('success', 'Skill created successfully!');
    }
    
    /**
     * Show the form for editing a skill.
     */
    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }
    
    /**
     * Update the specified skill.
     */
    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'percentage' => 'required|integer|min:0|max:100',
            'icon' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);
        
        $skill->update($validated);
        
        return redirect()->route('admin.skills.index')->with('success', 'Skill updated successfully!');
    }
    
    /**
     * Remove the specified skill.
     */
    public function destroy(Skill $skill)
    {
        $skill->delete();
        
        return redirect()->route('admin.skills.index')->with('success', 'Skill deleted successfully!');
    }
}
