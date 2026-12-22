<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploads;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    use StoresUploads;

    public const STATUSES = [
        'Yakunlangan' => 'emerald',
        'Ishlab chiqilmoqda' => 'amber',
    ];

    public const GRADIENTS = [
        'from-cyan-500 to-blue-600',
        'from-indigo-500 to-cyan-500',
        'from-violet-500 to-purple-600',
        'from-green-500 to-emerald-600',
        'from-yellow-400 to-amber-500',
        'from-orange-500 to-red-500',
        'from-pink-500 to-rose-500',
        'from-slate-600 to-slate-900',
    ];

    public function index()
    {
        return view('admin.projects.index', ['projects' => Project::ordered()->get()]);
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project(['status' => 'Yakunlangan', 'gradient' => self::GRADIENTS[0]])]);
    }

    public function store(Request $request)
    {
        $project = Project::create($this->validated($request));

        return redirect()->route('admin.projects.index')->with('success', "\"{$project->title}\" qo'shildi.");
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($this->validated($request, $project));

        return redirect()->route('admin.projects.index')->with('success', "\"{$project->title}\" yangilandi.");
    }

    public function destroy(Project $project)
    {
        $this->deleteUpload($project->image);
        $project->delete();

        return back()->with('success', "Loyiha o'chirildi.");
    }

    protected function validated(Request $request, ?Project $project = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('projects', 'slug')->ignore($project)],
            'description' => 'required|string|max:2000',
            'content' => 'nullable|string|max:50000',
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'gradient' => ['nullable', Rule::in(self::GRADIENTS)],
            'techs' => 'nullable|string|max:500',
            'github' => 'nullable|url|max:255',
            'demo' => 'nullable|url|max:255',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'translations' => 'nullable|array',
        ];
        foreach (Project::LOCALES as $locale) {
            $rules["translations.{$locale}.title"] = 'nullable|string|max:255';
            $rules["translations.{$locale}.description"] = 'nullable|string|max:2000';
            $rules["translations.{$locale}.content"] = 'nullable|string|max:50000';
        }
        $data = $request->validate($rules);

        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug(Str::before($data['title'], '—')) ?: Str::random(8);
        $data['status_color'] = self::STATUSES[$data['status']];
        $data['techs'] = array_values(array_filter(array_map('trim', explode(',', $data['techs'] ?? ''))));
        $data['demo_active'] = $request->boolean('demo_active') && filled($data['demo'] ?? null);
        $data['sort_order'] = $data['sort_order'] ?? (Project::max('sort_order') + 1);
        $data['translations'] = collect($data['translations'] ?? [])
            ->map(fn ($t) => array_filter($t ?? [], 'filled'))
            ->filter()
            ->all() ?: null;

        unset($data['image']);
        if ($request->hasFile('image')) {
            $this->deleteUpload($project?->image);
            $data['image'] = $this->storeUpload($request->file('image'), 'projects');
        } elseif ($request->boolean('remove_image') && $project) {
            $this->deleteUpload($project->image);
            $data['image'] = null;
        }

        return $data;
    }
}
