@extends('layouts.app')

@section('title', $project->translated_title . ' — Azatbek Ermalaev')
@section('meta_description', \Illuminate\Support\Str::limit($project->translated_description, 160))
@if ($project->image_url)
    @section('og_image', $project->image_url)
@endif

@push('head')
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->translated_title,
            'description' => $project->translated_description,
            'image' => $project->image_url,
            'url' => route('projects.show', $project),
            'author' => ['@type' => 'Person', 'name' => 'Azatbek Ermalaev', 'url' => url('/')],
            'keywords' => implode(', ', $project->techs ?? []),
            'codeRepository' => $project->github,
        ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
<section class="pt-24 pb-20 min-h-screen bg-gradient-to-br from-slate-50 via-white to-cyan-50/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-cyan-200/30 to-transparent rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-blue-200/20 to-transparent rounded-full blur-3xl"></div>

    <div class="max-w-5xl mx-auto px-6 lg:px-8 relative z-10">
        <a href="{{ route('projects') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-cyan-600 mb-8">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> {{ __('projects.back') }}
        </a>

        <div class="grid lg:grid-cols-5 gap-10 items-start mb-12">
            <div class="lg:col-span-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold mb-4 {{ $project->status === 'Yakunlangan' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $project->status === 'Yakunlangan' ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                    {{ $project->translated_status }}
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold text-slate-800 leading-tight mb-5">{{ $project->translated_title }}</h1>
                <p class="text-lg text-slate-600 leading-relaxed">{{ $project->translated_description }}</p>

                <div class="flex flex-wrap gap-3 mt-7">
                    @if ($project->has_live_demo)
                        <a href="{{ $project->demo }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-cyan-500/25 hover:shadow-xl transition-all">
                            <i data-lucide="globe" class="w-4 h-4"></i> {{ __('projects.live_demo') }}
                        </a>
                    @endif
                    @if ($project->github)
                        <a href="{{ $project->github }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-white/80 border border-slate-200/60 text-slate-700 text-sm font-semibold rounded-xl hover:border-cyan-400 transition-all">
                            <i data-lucide="github" class="w-4 h-4"></i> {{ __('projects.source_code') }}
                        </a>
                    @endif
                </div>
            </div>

            <aside class="lg:col-span-2 bg-white/90 backdrop-blur-sm border border-slate-200/70 rounded-2xl p-6 shadow-xl shadow-slate-200/50">
                <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">{{ __('projects.tech_used') }}</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($project->techs ?? [] as $tech)
                        <span class="px-3 py-1.5 rounded-lg bg-cyan-50 text-cyan-700 text-sm font-medium border border-cyan-100">{{ $tech }}</span>
                    @endforeach
                </div>
                @if ($project->has_live_demo)
                    <h2 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-2">{{ __('projects.website') }}</h2>
                    <a href="{{ $project->demo }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-cyan-600 hover:underline break-all">{{ parse_url($project->demo, PHP_URL_HOST) }}</a>
                @endif
            </aside>
        </div>

        <div class="rounded-2xl overflow-hidden shadow-2xl shadow-slate-300/40 border border-slate-200/70 bg-slate-900 mb-14">
            @if ($project->image_url)
                <img src="{{ $project->image_url }}" alt="{{ $project->translated_title }}" class="w-full max-h-[34rem] object-cover object-top">
            @else
                <div class="h-72 bg-gradient-to-br {{ $project->gradient ?? 'from-cyan-400 to-blue-500' }} flex items-center justify-center">
                    <i data-lucide="code-2" class="w-20 h-20 text-white"></i>
                </div>
            @endif
        </div>

        @if ($project->content_html)
            <div class="prose-blog max-w-3xl mx-auto mb-16">{!! $project->content_html !!}</div>
        @endif

        <div class="max-w-3xl mx-auto mb-16 p-7 rounded-2xl bg-gradient-to-r from-cyan-500 to-blue-600 text-white flex flex-col sm:flex-row sm:items-center gap-5 shadow-xl shadow-cyan-500/20">
            <div class="flex-1">
                <p class="text-lg font-bold">{{ __('projects.cta_title') }}</p>
                <p class="text-sm text-cyan-50">{{ __('projects.cta_desc') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white text-cyan-700 text-sm font-bold hover:bg-cyan-50">
                {{ __('nav.contact') }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if ($others->isNotEmpty())
            <h2 class="text-2xl font-bold text-slate-800 mb-6">{{ __('projects.other') }}</h2>
            <div class="grid sm:grid-cols-3 gap-6">
                @foreach ($others as $o)
                    <a href="{{ route('projects.show', $o) }}" class="group block bg-white/90 border border-slate-200/70 rounded-2xl overflow-hidden hover:shadow-xl hover:border-cyan-300 transition-all">
                        <div class="h-36 bg-slate-900 overflow-hidden">
                            @if ($o->image_url)
                                <img src="{{ $o->image_url }}" alt="{{ $o->translated_title }}" loading="lazy" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br {{ $o->gradient ?? 'from-cyan-400 to-blue-500' }}"></div>
                            @endif
                        </div>
                        <p class="p-4 font-semibold text-slate-800 group-hover:text-cyan-600 line-clamp-2">{{ $o->translated_title }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
