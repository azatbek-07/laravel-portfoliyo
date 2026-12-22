@extends('admin.layout')

@php
    use App\Http\Controllers\Admin\ProjectController as PC;
    $editing = $project->exists;
    $langNames = ['ru' => 'Ruscha', 'en' => 'Inglizcha', 'kaa' => 'Qoraqalpoqcha'];
@endphp

@section('title', $editing ? 'Loyihani tahrirlash' : 'Yangi loyiha')

@section('actions')
    <a href="{{ route('admin.projects.index') }}" class="admin-btn-ghost"><i data-lucide="arrow-left" class="w-4 h-4"></i> Orqaga</a>
@endsection

@section('content')
    <form method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
        class="grid lg:grid-cols-3 gap-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="lg:col-span-2 space-y-6">
            <section class="admin-card p-6 space-y-5">
                <h2 class="font-semibold text-white flex items-center gap-2"><img src="{{ asset('images/flags/uz.svg') }}" class="w-5 h-3.5 rounded-sm" alt="" onerror="this.remove()"> Asosiy (o'zbekcha)</h2>
                <div>
                    <label class="admin-label" for="title">Nomi *</label>
                    <input id="title" name="title" class="admin-input" required value="{{ old('title', $project->title) }}">
                </div>
                <div>
                    <label class="admin-label" for="description">Tavsif *</label>
                    <textarea id="description" name="description" rows="4" class="admin-input" required>{{ old('description', $project->description) }}</textarea>
                </div>
            </section>

            <section class="admin-card p-6">
                <h2 class="font-semibold text-white mb-1">Tarjimalar</h2>
                <p class="text-xs text-slate-500 mb-5">Bo'sh qoldirilsa, o'zbekcha matn ko'rsatiladi.</p>
                <div class="space-y-5">
                    @foreach (\App\Models\Project::LOCALES as $loc)
                        <details class="group rounded-xl border border-slate-800 bg-slate-950/40" @if(old("translations.$loc.title", $project->translations[$loc]['title'] ?? null)) open @endif>
                            <summary class="cursor-pointer list-none flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-300">
                                <span>{{ $langNames[$loc] }} <span class="text-slate-600 uppercase text-xs ml-1">{{ $loc }}</span></span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 group-open:rotate-180 transition-transform"></i>
                            </summary>
                            <div class="px-4 pb-4 space-y-3">
                                <input name="translations[{{ $loc }}][title]" class="admin-input" placeholder="Nomi"
                                    value="{{ old("translations.$loc.title", $project->translations[$loc]['title'] ?? '') }}">
                                <textarea name="translations[{{ $loc }}][description]" rows="3" class="admin-input" placeholder="Tavsif">{{ old("translations.$loc.description", $project->translations[$loc]['description'] ?? '') }}</textarea>
                            </div>
                        </details>
                    @endforeach
                </div>
            </section>

            <section class="admin-card p-6 grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="admin-label" for="techs">Texnologiyalar <span class="text-slate-500 font-normal">(vergul bilan)</span></label>
                    <input id="techs" name="techs" class="admin-input" placeholder="Laravel, PHP, MySQL, Tailwind CSS"
                        value="{{ old('techs', implode(', ', $project->techs ?? [])) }}">
                </div>
                <div>
                    <label class="admin-label" for="github">GitHub havola</label>
                    <input id="github" name="github" type="url" class="admin-input" placeholder="https://github.com/..." value="{{ old('github', $project->github) }}">
                </div>
                <div>
                    <label class="admin-label" for="demo">Demo havola</label>
                    <input id="demo" name="demo" type="url" class="admin-input" placeholder="https://..." value="{{ old('demo', $project->demo === '#' ? '' : $project->demo) }}">
                    <label class="mt-2 flex items-center gap-2 text-sm text-slate-400">
                        <input type="checkbox" name="demo_active" value="1" @checked(old('demo_active', $project->demo_active ?? true))> Demo faol (saytda tugma ko'rinadi)
                    </label>
                </div>
            </section>
        </div>

        <div class="space-y-6">
            <section class="admin-card p-6 space-y-5">
                <div>
                    <label class="admin-label" for="status">Holat</label>
                    <select id="status" name="status" class="admin-input">
                        @foreach (array_keys(PC::STATUSES) as $status)
                            <option value="{{ $status }}" @selected(old('status', $project->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="admin-label" for="sort_order">Tartib raqami</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" class="admin-input" placeholder="avtomatik" value="{{ old('sort_order', $project->sort_order) }}">
                </div>
                <div>
                    <label class="admin-label" for="slug">Slug (URL)</label>
                    <input id="slug" name="slug" class="admin-input" placeholder="avtomatik" value="{{ old('slug', $project->slug) }}">
                </div>
            </section>

            <section class="admin-card p-6 space-y-4">
                <label class="admin-label">Rasm</label>
                @if ($project->image_url)
                    <img src="{{ $project->image_url }}" alt="" class="w-full aspect-video rounded-xl object-cover object-top ring-1 ring-slate-700">
                    @if (str_starts_with($project->image, 'storage/'))
                        <label class="flex items-center gap-2 text-sm text-slate-400"><input type="checkbox" name="remove_image" value="1"> Rasmni o'chirish</label>
                    @endif
                @endif
                <input type="file" name="image" accept="image/png,image/jpeg,image/webp"
                    class="block w-full text-sm text-slate-400 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-800 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-slate-700">
                <p class="text-xs text-slate-500">JPG, PNG yoki WebP, 4 MB gacha. Rasm bo'lmasa, gradient ko'rsatiladi.</p>

                <div>
                    <label class="admin-label">Gradient</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach (PC::GRADIENTS as $g)
                            <label class="cursor-pointer">
                                <input type="radio" name="gradient" value="{{ $g }}" class="peer sr-only" @checked(old('gradient', $project->gradient) === $g)>
                                <span class="block h-9 rounded-lg bg-gradient-to-br {{ $g }} ring-2 ring-transparent peer-checked:ring-white"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            <button class="admin-btn w-full"><i data-lucide="save" class="w-4 h-4"></i> {{ $editing ? 'Saqlash' : "Qo'shish" }}</button>
        </div>
    </form>
@endsection
