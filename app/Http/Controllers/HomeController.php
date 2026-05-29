<?php

namespace App\Http\Controllers;

use App\Profile;
use App\Skill;
use App\Project;
use App\Experience;

class HomeController extends Controller {
    public function index() {
        $profile     = Profile::first();
        $skills      = Skill::orderBy('sort_order')->get();
        $projects    = Project::with('tags')->orderBy('sort_order')->get();
        $experiences = Experience::with('photos')->orderBy('sort_order')->get();

        return view('home', compact('profile', 'skills', 'projects', 'experiences'));
    }
}