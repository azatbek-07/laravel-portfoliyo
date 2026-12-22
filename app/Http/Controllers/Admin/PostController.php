<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploads;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    use StoresUploads;

    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::latest()->paginate(15)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['published_at' => now()])]);
    }

    public function store(Request $request)
    {
        $post = Post::create($this->validated($request));

        return redirect()->route('admin.posts.edit', $post)->with('success', "Maqola saqlandi.");
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Maqola yangilandi.');
    }

    public function destroy(Post $post)
    {
        $this->deleteUpload($post->cover);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', "Maqola o'chirildi.");
    }

    public function preview(Request $request)
    {
        return response()->json(['html' => (new Post(['body' => (string) $request->input('body')]))->html]);
    }

    /** Uploads an image from the editor and returns its URL for embedding in markdown. */
    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096']);

        return response()->json(['url' => asset($this->storeUpload($request->file('file'), 'posts'))]);
    }

    protected function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($post)],
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'tags' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:300',
            'published_at' => 'nullable|date',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $data['slug'] = ($data['slug'] ?? null) ?: (Str::slug($data['title']) ?: Str::random(8));
        $data['tags'] = array_values(array_filter(array_map('trim', explode(',', $data['tags'] ?? '')))) ?: null;
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? ($data['is_published'] ? now() : null);

        unset($data['cover']);
        if ($request->hasFile('cover')) {
            $this->deleteUpload($post?->cover);
            $data['cover'] = $this->storeUpload($request->file('cover'), 'posts');
        } elseif ($request->boolean('remove_cover') && $post) {
            $this->deleteUpload($post->cover);
            $data['cover'] = null;
        }

        return $data;
    }
}
