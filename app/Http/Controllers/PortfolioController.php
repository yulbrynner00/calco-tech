<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    // Page publique portfolio
    public function index()
    {
        $projects = Project::latest()->paginate(9);
        return view('portfolio', compact('projects'));
    }

    // Admin CRUD

    public function create()
    {
        return view('admin.portfolio.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'technologies' => 'nullable|string|max:255',
        ]);

        Project::create($request->all());

        return redirect()->route('admin.portfolio.index')->with('success', 'Projet ajouté.');
    }

    public function edit(Project $project)
    {
        return view('admin.portfolio.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'technologies' => 'nullable|string|max:255',
        ]);

        $project->update($request->all());

        return redirect()->route('admin.portfolio.index')->with('success', 'Projet mis à jour.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.portfolio.index')->with('success', 'Projet supprimé.');
    }
}