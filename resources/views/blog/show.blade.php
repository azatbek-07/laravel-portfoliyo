@extends('layouts.app')

@section('title', $post->title . ' — Azatbek Ermalaev')
@section('meta_description', $post->meta_description ?: $post->summary)
@section('og_type', 'article')
@if ($post->cover_url)
    @section('og_image', $post->cover_url)
@endif

@push('head')
    <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}" />
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}" />
    @foreach ($post->tags ?? [] as $t)
        <meta property="article:tag" content="{{ $t }}" />
    @endforeach
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->meta_description ?: $post->summary,
            'image' => $post->cover_url ?: asset('images/og-default.png'),
            'datePublished' => $post->published_at->toAtomString(),
            'dateModified' => $post->updated_at->toAtomString(),
            'author' => ['@type' => 'Person', 'name' => 'Azatbek Ermalaev', 'url' => url('/')],
            'mainEntityOfPage' => route('blog.show', $post),
            'keywords' => implode(', ', $post->tags ?? []),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
@endpush

@section('content')
<article class="pt-24 pb-20 min-h-screen bg-gradient-to-br from-slate-50 via-white to-cyan-50/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-cyan-200/30 to-transparent rounded-full blur-3xl"></div>

    <div class="max-w-3xl mx-auto px-6 lg:px-8 relative z-10">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-cyan-600 mb-8">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> {{ __('blog.back') }}
        </a>

        <header class="mb-10">
            @if ($post->tags)
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach ($post->tags as $t)
                        <a href="{{ route('blog.index', ['tag' => $t]) }}" class="px-3 py-1 rounded-full bg-cyan-50 text-cyan-700 text-xs font-semibold hover:bg-cyan-100">#{{ $t }}</a>
                    @endforeach
                </div>
            @endif
            <h1 class="text-3xl md:text-5xl font-extrabold text-slate-800 leading-tight mb-5">{{ $post->title }}</h1>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-slate-500">
                <span class="inline-flex items-center gap-2">
                    <img src="{{ asset('images/rasmim3.jpg') }}" alt="Azatbek Ermalaev" class="w-8 h-8 rounded-full object-cover ring-2 ring-cyan-200">
                    <span class="font-semibold text-slate-700">Azatbek Ermalaev</span>
                </span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4"></i> {{ $post->published_at->translatedFormat('d F Y') }}</span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4"></i> {{ __('blog.min_read', ['n' => $post->reading_time]) }}</span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="eye" class="w-4 h-4"></i> {{ $post->views }}</span>
            </div>
        </header>

        @if ($post->cover_url)
            <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="w-full rounded-2xl shadow-xl mb-10">
        @endif

        <div class="prose-blog">{!! $post->html !!}</div>

        <div class="mt-14 p-6 rounded-2xl bg-white/90 border border-slate-200/70 shadow-lg flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <p class="font-bold text-slate-800">{{ __('blog.share_title') }}</p>
                <p class="text-sm text-slate-500">{{ __('blog.share_desc') }}</p>
            </div>
            <div class="flex gap-2">
                <a href="https://t.me/share/url?url={{ urlencode(route('blog.show', $post)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-sky-500 hover:bg-sky-600 text-white text-sm font-semibold"><i data-lucide="send" class="w-4 h-4"></i> Telegram</a>
                <button type="button" onclick="navigator.clipboard.writeText(@js(route('blog.show', $post))); this.querySelector('span').textContent = @js(__('blog.copied'))"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold cursor-pointer"><i data-lucide="link" class="w-4 h-4"></i> <span>{{ __('blog.copy_link') }}</span></button>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16">
                <h2 class="text-2xl font-bold text-slate-800 mb-6">{{ __('blog.related') }}</h2>
                <div class="grid sm:grid-cols-3 gap-5">
                    @foreach ($related as $r)
                        <a href="{{ route('blog.show', $r) }}" class="group block p-5 rounded-2xl bg-white/90 border border-slate-200/70 hover:border-cyan-300 hover:shadow-lg transition-all">
                            <p class="text-xs text-slate-400 mb-2">{{ $r->published_at->translatedFormat('d M Y') }}</p>
                            <p class="font-semibold text-slate-800 group-hover:text-cyan-600 line-clamp-3">{{ $r->title }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</article>
@endsection
