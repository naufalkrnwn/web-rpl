<?php

namespace App\Http\Controllers;

use App\Models\Project;

class FrontendController extends Controller
{
    public function index()
    {
        $project = Project::latest()->take(6)->get();

        return view('welcome', compact('project'));
    }
}
