<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::withCount('projects')->get();
        // Ici tu peux aussi récupérer d'autres infos d'entreprise depuis une config ou table

        return view('about', compact('teamMembers'));
    }
}
