<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Testimonial;
use App\Services\GitHubStats;

class HomeController extends Controller
{
    public function index(GitHubStats $github)
    {
        return view('home.index', [
            'featured' => Project::ordered()->take(3)->get(),
            'posts' => Post::published()->take(3)->get(),
            'testimonials' => Testimonial::published()->with('project')->take(6)->get(),
            'github' => $github->get(),
        ]);
    }
}
