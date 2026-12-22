<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TimelineItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimelineController extends Controller
{
    public function index()
    {
        return view('admin.timeline.index', ['items' => TimelineItem::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.timeline.form', ['item' => new TimelineItem(['type' => 'work', 'is_visible' => true])]);
    }

    public function store(Request $request)
    {
        TimelineItem::create($this->validated($request));

        return redirect()->route('admin.timeline.index')->with('success', "Yozuv qo'shildi.");
    }

    public function edit(TimelineItem $item)
    {
        return view('admin.timeline.form', compact('item'));
    }

    public function update(Request $request, TimelineItem $item)
    {
        $item->update($this->validated($request));

        return redirect()->route('admin.timeline.index')->with('success', 'Yozuv yangilandi.');
    }

    public function destroy(TimelineItem $item)
    {
        $item->delete();

        return back()->with('success', "Yozuv o'chirildi.");
    }

    protected function validated(Request $request): array
    {
        $rules = [
            'type' => ['required', Rule::in(array_keys(TimelineItem::TYPES))],
            'title' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'period' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'translations' => 'nullable|array',
        ];
        foreach (TimelineItem::LOCALES as $loc) {
            foreach (['title', 'organization', 'period', 'description'] as $f) {
                $rules["translations.{$loc}.{$f}"] = 'nullable|string|max:2000';
            }
        }
        $data = $request->validate($rules);

        $data['is_current'] = $request->boolean('is_current');
        $data['is_visible'] = $request->boolean('is_visible');
        $data['sort_order'] = $data['sort_order'] ?? (TimelineItem::max('sort_order') + 1);
        $data['translations'] = collect($data['translations'] ?? [])
            ->map(fn ($t) => array_filter($t ?? [], 'filled'))->filter()->all() ?: null;

        return $data;
    }
}
