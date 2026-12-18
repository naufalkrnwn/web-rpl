<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $project = Project::latest()->paginate(9);

        return view('frontend.project.index', compact('project'));
    }

    public function show($slug)
    {
        $project = Project::where('slug', $slug)
            ->firstOrFail();

        return view('frontend.project.show', compact('project'));
    }
}