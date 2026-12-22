@extends('layouts.app')

@section('title', __('meta.home_title'))

@section('content')

<!-- Hero Section -->
<section class="min-h-screen flex items-center pt-16 bg-gradient-to-br from-slate-50 via-white to-cyan-50/30 relative overflow-hidden">
    <!-- Dekorativ blobs -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-cyan-200/30 to-transparent rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-blue-200/20 to-transparent rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-cyan-100/10 rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-6 lg:px-8 py-20 w-full relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <div>
                    <span class="inline-flex items-center px-4 py-1.5 bg-gradient-to-r from-cyan-500/10 to-blue-500/10 text-cyan-600 text-xs font-semibold rounded-full border border-cyan-200/30 backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                            <polyline points="16 18 22 12 16 6" />
                            <polyline points="8 6 2 12 8 18" />
                        </svg>
                        {{ __('home.role') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 ml-2 px-4 py-1.5 bg-amber-500/10 text-amber-700 text-xs font-semibold rounded-full border border-amber-200/50">
                        <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
                        {{ __('home.teacher_badge') }}
                    </span>
                </div>

                <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-800 leading-tight">
                    Azatbek<br>
                    <span class="bg-gradient-to-r from-cyan-600 to-blue-600 bg-clip-text text-transparent">Ermalaev</span>
                </h1>

                <p class="text-lg text-slate-600 leading-relaxed max-w-lg">
                    {{ __('home.bio') }}
                </p>

                <div class="flex items-center space-x-4 text-sm text-slate-500">
                    <span class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1.5 text-cyan-500">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        {{ __('home.location') }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('projects') }}" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-cyan-500/30 transition-all hover:-translate-y-0.5 inline-flex items-center">
                        {{ __('home.my_projects') }}
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="ml-2">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('about') }}" class="px-6 py-3 bg-white/80 backdrop-blur-sm border border-slate-200/60 text-slate-700 text-sm font-semibold rounded-xl hover:border-cyan-400 hover:text-cyan-600 hover:shadow-lg transition-all hover:-translate-y-0.5 inline-flex items-center">
                        {{ __('home.about_me') }}
                    </a>
                </div>

                <div class="flex items-center space-x-4 pt-4">
                    <a href="https://t.me/A_z_a_t_b_e_k" target="_blank" class="w-11 h-11 bg-white/80 backdrop-blur-sm border border-slate-200/60 rounded-xl flex items-center justify-center text-slate-500 hover:border-cyan-400 hover:text-cyan-600 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 2 11 13" />
                            <path d="M22 2 15 22l-4-9-9-4Z" />
                        </svg>
                    </a>
                    <a href="https://instagram.com/ermalaev_azatbek" target="_blank" class="w-11 h-11 bg-white/80 backdrop-blur-sm border border-slate-200/60 rounded-xl flex items-center justify-center text-slate-500 hover:border-pink-400 hover:text-pink-600 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                        </svg>
                    </a>
                    <a href="https://github.com/azatbek-07" target="_blank" class="w-11 h-11 bg-white/80 backdrop-blur-sm border border-slate-200/60 rounded-xl flex items-center justify-center text-slate-500 hover:border-slate-400 hover:text-slate-800 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4" />
                            <path d="M9 18c-4.51 2-5-2-7-2" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="block mt-10 lg:mt-0">
                <div class="relative">

                    {{-- RASM --}}
                    <div class="w-full h-80 sm:h-96 rounded-2xl overflow-hidden relative shadow-2xl shadow-cyan-100/30">

                        <img
                            src="{{ asset('images/rasmim3.jpg') }}"
                            alt="Azatbek Ermalaev"
                            class="w-full h-full object-cover">

                        {{-- Gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-slate-900/20 to-transparent"></div>

                    </div>

                    {{-- Talaba --}}
                    <div class="absolute -top-4 -right-2 sm:-right-4 bg-white/90 backdrop-blur-sm border border-slate-200/60 rounded-xl px-4 py-3 shadow-xl">
                        <p class="text-xs text-slate-400 font-medium">{{ __('home.student') }}</p>
                        <p class="text-lg font-extrabold text-slate-800">{{ __('home.year') }}</p>
                    </div>

                    {{-- Universitet --}}
                    <div class="absolute -bottom-4 -left-2 sm:-left-4 bg-white/90 backdrop-blur-sm border border-slate-200/60 rounded-xl px-4 py-3 shadow-xl">
                        <p class="text-xs text-slate-400 font-medium">{{ __('home.university') }}</p>
                        <p class="text-sm font-bold text-slate-800">{{ __('home.samdu') }}</p>
                    </div>

                    {{-- Dekorativ nuqtalar --}}
                    <div class="absolute top-1/2 -right-3 lg:-right-6 w-3 h-3 bg-cyan-500 rounded-full animate-pulse shadow-lg shadow-cyan-500/50"></div>

                    <div class="absolute top-1/3 -left-3 lg:-left-6 w-2.5 h-2.5 bg-blue-500 rounded-full shadow-lg shadow-blue-500/50"></div>

                    <div class="absolute bottom-1/3 -right-3 lg:-right-6 w-2 h-2 bg-emerald-400 rounded-full"></div>

                </div>
            </div>
        </div>
    </div>
</section>


{{-- ========================= STATS ========================= --}}
<section class="py-14 bg-white border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-6 lg:px-8 grid grid-cols-2 md:grid-cols-4 gap-6">
        @php
            $stats = [
                ['value' => '50+', 'label' => __('home.stat_students'), 'icon' => 'users'],
                ['value' => $featured->count() ? \App\Models\Project::count() . '+' : '—', 'label' => __('home.stat_projects'), 'icon' => 'folder-git-2'],
                ['value' => $github ? $github['repos'] : '20+', 'label' => __('home.stat_repos'), 'icon' => 'github'],
                ['value' => '4', 'label' => __('home.stat_languages'), 'icon' => 'languages'],
            ];
        @endphp
        @foreach ($stats as $stat)
            <div class="text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-gradient-to-br from-cyan-500/10 to-blue-500/10 text-cyan-600 flex items-center justify-center">
                    <i data-lucide="{{ $stat['icon'] }}" class="w-5 h-5"></i>
                </div>
                <p class="text-3xl md:text-4xl font-extrabold text-slate-800 tabular-nums">{{ $stat['value'] }}</p>
                <p class="text-sm text-slate-500 mt-1">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ========================= TEACHING ========================= --}}
<section class="py-20 bg-gradient-to-br from-slate-50 via-white to-cyan-50/30">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy to-slate-900 bg-navy p-8 md:p-12 text-white shadow-2xl">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl"></div>
            <div class="relative grid md:grid-cols-5 gap-10 items-center">
                <div class="md:col-span-3">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/15 text-amber-300 text-xs font-semibold mb-4">
                        <i data-lucide="graduation-cap" class="w-4 h-4"></i> {{ __('home.teach_badge') }}
                    </span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-4">{{ __('home.teach_title') }}</h2>
                    <p class="text-slate-300 leading-relaxed mb-6">{{ __('home.teach_text') }}</p>
                    <div class="flex flex-wrap gap-2 mb-8">
                        @foreach (['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel', 'Git'] as $t)
                            <span class="px-3 py-1 rounded-lg bg-white/10 text-sm text-cyan-100">{{ $t }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-cyan-500/25 hover:shadow-xl transition-all">
                        {{ __('home.teach_cta') }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
                <div class="md:col-span-2 grid grid-cols-2 gap-4">
                    <div class="col-span-2 rounded-2xl bg-white/5 border border-white/10 p-6 text-center">
                        <p class="text-5xl font-extrabold bg-gradient-to-r from-cyan-300 to-blue-300 bg-clip-text text-transparent">50+</p>
                        <p class="text-sm text-slate-300 mt-1">{{ __('home.stat_students') }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                        <i data-lucide="code-xml" class="w-6 h-6 text-cyan-300 mb-2"></i>
                        <p class="text-sm font-semibold">{{ __('home.teach_point_1') }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                        <i data-lucide="rocket" class="w-6 h-6 text-cyan-300 mb-2"></i>
                        <p class="text-sm font-semibold">{{ __('home.teach_point_2') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========================= TECH STACK ========================= --}}
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-3">{{ __('home.stack_title') }}</h2>
            <p class="text-slate-500 max-w-xl mx-auto">{{ __('home.stack_subtitle') }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach (config('portfolio.stack') as $group => $items)
                <div class="rounded-2xl border border-slate-200/70 bg-slate-50/60 p-6">
                    <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-5">{{ $group }}</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($items as $tech)
                            <div class="flex items-center gap-3 rounded-xl bg-white border border-slate-200/70 px-3 py-2.5 hover:border-cyan-300 hover:shadow-md transition-all">
                                <img src="https://cdn.simpleicons.org/{{ $tech['slug'] }}" alt="" loading="lazy" class="w-6 h-6 shrink-0" onerror="this.style.display='none'">
                                <span class="text-sm font-semibold text-slate-700 leading-tight">{{ $tech['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========================= FEATURED PROJECTS ========================= --}}
@if ($featured->isNotEmpty())
<section class="py-20 bg-gradient-to-br from-slate-50 via-white to-cyan-50/30">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-2">{{ __('home.featured_title') }}</h2>
                <p class="text-slate-500">{{ __('home.featured_subtitle') }}</p>
            </div>
            <a href="{{ route('projects') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:text-cyan-700">{{ __('home.all_projects') }} <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        <div class="grid md:grid-cols-3 gap-7">
            @foreach ($featured as $project)
                <a href="{{ route('projects.show', $project) }}" class="group flex flex-col bg-white/90 border border-slate-200/70 rounded-2xl overflow-hidden shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-cyan-200/40 hover:border-cyan-300/60 transition-all duration-500 hover:-translate-y-1.5">
                    <div class="h-48 bg-slate-900 overflow-hidden">
                        @if ($project->image_url)
                            <img src="{{ $project->image_url }}" alt="{{ $project->translated_title }}" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br {{ $project->gradient ?? 'from-cyan-400 to-blue-500' }} flex items-center justify-center"><i data-lucide="code-2" class="w-14 h-14 text-white"></i></div>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-lg font-bold text-slate-800 group-hover:text-cyan-600 transition-colors mb-2">{{ $project->translated_title }}</h3>
                        <p class="text-sm text-slate-500 line-clamp-3 flex-1">{{ $project->translated_description }}</p>
                        <div class="flex flex-wrap gap-1.5 mt-4">
                            @foreach (array_slice($project->techs ?? [], 0, 3) as $tech)
                                <span class="px-2.5 py-0.5 bg-cyan-50 text-cyan-700 text-xs font-semibold rounded-md">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ========================= GITHUB ========================= --}}
@if ($github)
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-2">{{ __('home.github_title') }}</h2>
                <p class="text-slate-500">{{ __('home.github_subtitle') }}</p>
            </div>
            <a href="{{ $github['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-700">
                <i data-lucide="github" class="w-4 h-4"></i> {{ \App\Services\GitHubStats::USERNAME }}
            </a>
        </div>
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="rounded-2xl border border-slate-200/70 bg-slate-50/60 p-6">
                <div class="grid grid-cols-3 gap-3 text-center mb-6">
                    <div><p class="text-2xl font-extrabold text-slate-800">{{ $github['repos'] }}</p><p class="text-xs text-slate-500">{{ __('home.gh_repos') }}</p></div>
                    <div><p class="text-2xl font-extrabold text-slate-800">{{ $github['stars'] }}</p><p class="text-xs text-slate-500">{{ __('home.gh_stars') }}</p></div>
                    <div><p class="text-2xl font-extrabold text-slate-800">{{ $github['followers'] }}</p><p class="text-xs text-slate-500">{{ __('home.gh_followers') }}</p></div>
                </div>
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">{{ __('home.gh_languages') }}</h3>
                @php $langColors = ['Blade' => 'bg-rose-500', 'PHP' => 'bg-indigo-500', 'JavaScript' => 'bg-yellow-400', 'HTML' => 'bg-orange-500', 'CSS' => 'bg-sky-500', 'TypeScript' => 'bg-blue-600', 'Python' => 'bg-emerald-500']; @endphp
                <div class="flex h-2.5 rounded-full overflow-hidden mb-4 bg-slate-200">
                    @foreach ($github['languages'] as $l)
                        <div class="{{ $langColors[$l['name']] ?? 'bg-slate-400' }}" style="width: {{ $l['percent'] }}%"></div>
                    @endforeach
                </div>
                <ul class="space-y-2">
                    @foreach ($github['languages'] as $l)
                        <li class="flex items-center gap-2 text-sm">
                            <span class="w-2.5 h-2.5 rounded-full {{ $langColors[$l['name']] ?? 'bg-slate-400' }}"></span>
                            <span class="text-slate-700 font-medium">{{ $l['name'] }}</span>
                            <span class="ml-auto text-slate-400 tabular-nums">{{ $l['percent'] }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-2 grid sm:grid-cols-2 gap-4">
                @foreach ($github['recent'] as $repo)
                    <a href="{{ $repo['url'] }}" target="_blank" rel="noopener" class="group rounded-2xl border border-slate-200/70 bg-white p-5 hover:border-cyan-300 hover:shadow-lg transition-all flex flex-col">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="book-marked" class="w-4 h-4 text-slate-400"></i>
                            <span class="font-semibold text-slate-800 group-hover:text-cyan-600 truncate">{{ $repo['name'] }}</span>
                        </div>
                        <p class="text-sm text-slate-500 line-clamp-2 flex-1">{{ $repo['description'] ?: '—' }}</p>
                        <div class="flex items-center gap-4 mt-4 text-xs text-slate-500">
                            @if ($repo['language'])
                                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full {{ $langColors[$repo['language']] ?? 'bg-slate-400' }}"></span>{{ $repo['language'] }}</span>
                            @endif
                            <span class="inline-flex items-center gap-1"><i data-lucide="star" class="w-3.5 h-3.5"></i>{{ $repo['stars'] }}</span>
                            <span class="ml-auto">{{ \Illuminate\Support\Carbon::parse($repo['pushed_at'])->diffForHumans() }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ========================= TESTIMONIALS ========================= --}}
@if ($testimonials->isNotEmpty())
<section class="py-20 bg-gradient-to-br from-slate-50 via-white to-cyan-50/30">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-3">{{ __('home.testimonials_title') }}</h2>
            <p class="text-slate-500">{{ __('home.testimonials_subtitle') }}</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($testimonials as $t)
                <figure class="flex flex-col rounded-2xl bg-white/90 border border-slate-200/70 p-6 shadow-xl shadow-slate-200/50">
                    <div class="text-amber-400 mb-3 tracking-wider" aria-label="{{ $t->rating }}/5">{{ str_repeat('★', $t->rating) }}<span class="text-slate-200">{{ str_repeat('★', 5 - $t->rating) }}</span></div>
                    <blockquote class="text-slate-600 leading-relaxed flex-1">"{{ $t->text }}"</blockquote>
                    <figcaption class="flex items-center gap-3 mt-6 pt-5 border-t border-slate-100">
                        @if ($t->avatar_url)
                            <img src="{{ $t->avatar_url }}" alt="{{ $t->name }}" class="w-11 h-11 rounded-full object-cover">
                        @else
                            <span class="w-11 h-11 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 text-white flex items-center justify-center font-bold text-sm">{{ $t->initials }}</span>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-800">{{ $t->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $t->role }}@if ($t->project) · <a href="{{ route('projects.show', $t->project) }}" class="text-cyan-600 hover:underline">{{ $t->project->translated_title }}</a>@endif</p>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ========================= LATEST POSTS ========================= --}}
@if ($posts->isNotEmpty())
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800">{{ __('home.posts_title') }}</h2>
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600 hover:text-cyan-700">{{ __('blog.back') }} <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <a href="{{ route('blog.show', $post) }}" class="group block rounded-2xl border border-slate-200/70 bg-slate-50/60 p-6 hover:bg-white hover:border-cyan-300 hover:shadow-lg transition-all">
                    <p class="text-xs text-slate-400 mb-2">{{ $post->published_at->translatedFormat('d M Y') }} · {{ __('blog.min_read', ['n' => $post->reading_time]) }}</p>
                    <h3 class="font-bold text-slate-800 group-hover:text-cyan-600 mb-2 line-clamp-2">{{ $post->title }}</h3>
                    <p class="text-sm text-slate-500 line-clamp-3">{{ $post->summary }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ========================= CTA ========================= --}}
<section class="py-20 bg-gradient-to-br from-slate-50 via-white to-cyan-50/30">
    <div class="max-w-4xl mx-auto px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-extrabold text-slate-800 mb-4">{{ __('home.cta_title') }}</h2>
        <p class="text-slate-500 text-lg mb-8">{{ __('home.cta_text') }}</p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-7 py-3.5 bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold rounded-xl shadow-lg shadow-cyan-500/25 hover:shadow-xl transition-all">
                <i data-lucide="send" class="w-4 h-4"></i> {{ __('nav.contact') }}
            </a>
            <a href="{{ route('resume') }}" target="_blank" class="inline-flex items-center gap-2 px-7 py-3.5 bg-white/80 border border-slate-200/60 text-slate-700 font-semibold rounded-xl hover:border-cyan-400 transition-all">
                <i data-lucide="download" class="w-4 h-4"></i> {{ __('resume.download') }}
            </a>
        </div>
    </div>
</section>

@endsection
