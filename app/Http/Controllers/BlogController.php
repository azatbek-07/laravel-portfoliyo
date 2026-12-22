<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $tag = $request->query('tag');

        $posts = Post::published()
            ->when($tag, fn ($q) => $q->whereJsonContains('tags', $tag))
            ->paginate(9)
            ->withQueryString();

        $tags = Post::published()->pluck('tags')->flatten()->filter()->countBy()->sortDesc()->keys()->take(15);

        return view('blog.index', compact('posts', 'tags', 'tag'));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && $post->published_at && $post->published_at->isPast(), 404);

        $sessionKey = "post_viewed_{$post->id}";
        if (! session()->has($sessionKey)) {
            $post->increment('views');
            session()->put($sessionKey, true);
        }

        $related = Post::published()->whereKeyNot($post->id)->take(3)->get();

        return view('blog.show', compact('post', 'related'));
    }

    public function feed()
    {
        $posts = Post::published()->take(20)->get();

        return response()->view('blog.feed', compact('posts'))->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
