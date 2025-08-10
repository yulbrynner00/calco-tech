<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Project;
use App\Models\TeamMember;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function dashboard()
    {
        $servicesCount = Service::count();
        $projectsCount = Project::count();
        $teamCount = TeamMember::count();
        $messagesCount = Message::count();

        return view('admin.dashboard', compact('servicesCount', 'projectsCount', 'teamCount', 'messagesCount'));
    }

    // ✅ Liste des services
    public function services()
    {
        $services = Service::all();
        return view('admin.services', compact('services'));
    }

    // ✅ Formulaire de création d’un service
    public function createService()
    {
        return view('admin.services.create');
    }

    // ✅ Stocker un service
    public function storeService(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'technologies' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
        ]);

        Service::create($request->only(['name', 'description', 'technologies', 'icon']));

        return redirect()->route('admin.services')->with('success', 'Service ajouté avec succès.');
    }

    // ✅ Formulaire modification d’un service
    public function editService($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    // ✅ Mise à jour d’un service
    public function updateService(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'technologies' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
        ]);

        $service = Service::findOrFail($id);
        $service->update($request->only(['name', 'description', 'technologies', 'icon']));

        return redirect()->route('admin.services')->with('success', 'Service mis à jour.');
    }

    // ✅ Suppression d’un service
    public function destroyService($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.services')->with('success', 'Service supprimé.');
    }

    // ✅ Liste des projets
    public function portfolio()
    {
        $projects = Project::all();
        return view('admin.portfolio', compact('projects'));
    }

    // ✅ Formulaire ajout projet
    public function createProject()
    {
        $teamMembers = \App\Models\TeamMember::all();
        return view('admin.portfolio.create', compact('teamMembers'));
    }

    // ✅ Stocker un projet
    public function storeProject(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $data['image'] = $path;
        }

        Project::create($data);

        return redirect()->route('admin.portfolio')->with('success', 'Projet ajouté.');
    }

    // ✅ Modifier un projet
    public function editProject($id)
    {
        $project = Project::findOrFail($id);
        $teamMembers = \App\Models\TeamMember::all();
        return view('admin.portfolio.edit', compact('project', 'teamMembers'));
    }

    public function updateProject(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $project = Project::findOrFail($id);
        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($project->image && \Storage::disk('public')->exists($project->image)) {
                \Storage::disk('public')->delete($project->image);
            }
            $path = $request->file('image')->store('projects', 'public');
            $data['image'] = $path;
        }

        $project->update($data);

        return redirect()->route('admin.portfolio')->with('success', 'Projet mis à jour.');
    }

    public function destroyProject($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('admin.portfolio')->with('success', 'Projet supprimé.');
    }

    // ✅ Liste membres équipe
    public function team()
    {
        $teamMembers = TeamMember::all();
        return view('admin.team', compact('teamMembers'));
    }

    public function createTeamMember()
    {
        return view('admin.team.create');
    }

    public function storeTeamMember(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['name', 'role', 'bio']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('team', 'public');
            $data['image'] = $path;
        }

        TeamMember::create($data);

        return redirect()->route('admin.team')->with('success', 'Membre ajouté.');
    }

    public function editTeamMember($id)
    {
        $member = TeamMember::findOrFail($id);
        return view('admin.team.edit', compact('member'));
    }

    public function updateTeamMember(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $member = TeamMember::findOrFail($id);
        $data = $request->only(['name', 'role', 'bio']);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($member->image && \Storage::disk('public')->exists($member->image)) {
                \Storage::disk('public')->delete($member->image);
            }
            $path = $request->file('image')->store('team', 'public');
            $data['image'] = $path;
        }

        $member->update($data);

        return redirect()->route('admin.team')->with('success', 'Membre mis à jour.');
    }

    public function destroyTeamMember($id)
    {
        $member = TeamMember::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.team')->with('success', 'Membre supprimé.');
    }

    // ✅ Messages reçus
    public function messages()
    {
        $messages = Message::all();
        return view('admin.messages', compact('messages'));
    }

    public function destroyMessage($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return redirect()->route('admin.messages')->with('success', 'Message supprimé.');
    }
}
