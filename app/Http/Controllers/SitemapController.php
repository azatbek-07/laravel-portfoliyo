<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('projects'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('services'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('blog.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('contact'), 'priority' => '0.6', 'changefreq' => 'yearly'],
        ]);

        foreach (Project::ordered()->get(['slug', 'updated_at']) as $project) {
            $urls->push([
                'loc' => route('projects.show', $project),
                'lastmod' => $project->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ]);
        }

        foreach (Post::published()->get(['slug', 'updated_at']) as $post) {
            $urls->push([
                'loc' => route('blog.show', $post),
                'lastmod' => $post->updated_at->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ]);
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
