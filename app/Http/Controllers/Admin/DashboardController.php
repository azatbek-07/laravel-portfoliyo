<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'posts' => Post::count(),
                'published' => Post::where('is_published', true)->count(),
                'views' => (int) Post::sum('views'),
                'messages' => ContactMessage::count(),
                'unread' => ContactMessage::unread()->count(),
            ],
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'latestPosts' => Post::latest()->take(5)->get(),
        ]);
    }
}
