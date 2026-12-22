<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploads;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use StoresUploads;

    public function index()
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::with('project')->orderBy('sort_order')->orderByDesc('id')->get()]);
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['rating' => 5, 'is_published' => true]), 'projects' => Project::ordered()->get()]);
    }

    public function store(Request $request)
    {
        Testimonial::create($this->validated($request));

        return redirect()->route('admin.testimonials.index')->with('success', "Fikr qo'shildi.");
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial, 'projects' => Project::ordered()->get()]);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $testimonial->update($this->validated($request, $testimonial));

        return redirect()->route('admin.testimonials.index')->with('success', 'Fikr yangilandi.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $this->deleteUpload($testimonial->avatar);
        $testimonial->delete();

        return back()->with('success', "Fikr o'chirildi.");
    }

    protected function validated(Request $request, ?Testimonial $testimonial = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'text' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
            'project_id' => 'nullable|exists:projects,id',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        unset($data['avatar']);
        if ($request->hasFile('avatar')) {
            $this->deleteUpload($testimonial?->avatar);
            $data['avatar'] = $this->storeUpload($request->file('avatar'), 'avatars');
        } elseif ($request->boolean('remove_avatar') && $testimonial) {
            $this->deleteUpload($testimonial->avatar);
            $data['avatar'] = null;
        }

        return $data;
    }
}
