@extends('layouts.app')

@section('title', __('meta.blog_title'))
@section('meta_description', __('meta.blog_description'))

@section('content')
<section class="pt-24 pb-20 min-h-screen bg-gradient-to-br from-slate-50 via-white to-cyan-50/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-bl from-cyan-200/30 to-transparent rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-blue-200/20 to-transparent rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="mb-12 text-center lg:text-left">
            <span class="inline-flex items-center px-4 py-1.5 bg-gradient-to-r from-cyan-500/10 to-blue-500/10 text-cyan-600 text-xs font-semibold rounded-full mb-4 border border-cyan-200/30 backdrop-blur-sm">
                <span class="w-1.5 h-1.5 bg-cyan-500 rounded-full mr-2 animate-pulse"></span>
                <i data-lucide="newspaper" class="w-4 h-4 mr-2"></i>
                {{ __('blog.badge') }}
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-800 mb-4">
                <span class="bg-gradient-to-r from-cyan-600 to-blue-600 bg-clip-text text-transparent">{{ __('blog.title') }}</span>
            </h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto lg:mx-0">{{ __('blog.subtitle') }}</p>
            <div class="w-24 h-1 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full mt-4 mx-auto lg:mx-0"></div>
        </div>

        @if ($tags->isNotEmpty())
            <div class="flex flex-wrap justify-center lg:justify-start gap-2 mb-10">
                <a href="{{ route('blog.index') }}"
                    class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors {{ $tag ? 'bg-white border-slate-200 text-slate-600 hover:border-cyan-400' : 'bg-cyan-500 border-cyan-500 text-white' }}">{{ __('blog.all') }}</a>
                @foreach ($tags as $t)
                    <a href="{{ route('blog.index', ['tag' => $t]) }}"
                        class="px-4 py-1.5 rounded-full text-sm font-medium border transition-colors {{ $tag === $t ? 'bg-cyan-500 border-cyan-500 text-white' : 'bg-white border-slate-200 text-slate-600 hover:border-cyan-400' }}">#{{ $t }}</a>
                @endforeach
            </div>
        @endif

        @if ($posts->isNotEmpty())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach ($posts as $post)
                    <a href="{{ route('blog.show', $post) }}"
                        class="group flex flex-col bg-white/90 backdrop-blur-sm border border-slate-200/70 rounded-2xl overflow-hidden shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-cyan-200/40 hover:border-cyan-300/60 transition-all duration-500 hover:-translate-y-1.5">
                        <div class="relative h-48 overflow-hidden bg-slate-900">
                            @if ($post->cover_url)
                                <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-cyan-500 to-blue-700 flex items-center justify-center">
                                    <i data-lucide="file-code-2" class="w-14 h-14 text-white/80"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 flex flex-col p-6">
                            <div class="flex items-center gap-3 text-xs text-slate-400 mb-3">
                                <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> {{ $post->published_at->translatedFormat('d M Y') }}</span>
                                <span class="inline-flex items-center gap-1"><i data-lucide="clock" class="w-3.5 h-3.5"></i> {{ __('blog.min_read', ['n' => $post->reading_time]) }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-800 mb-2 group-hover:text-cyan-600 transition-colors line-clamp-2">{{ $post->title }}</h2>
                            <p class="text-sm text-slate-500 leading-relaxed line-clamp-3 flex-1">{{ $post->summary }}</p>
                            <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-cyan-600">
                                {{ __('blog.read_more') }} <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="flex justify-center gap-3 mt-12">
                    @if (! $posts->onFirstPage())
                        <a href="{{ $posts->previousPageUrl() }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-cyan-400"><i data-lucide="arrow-left" class="w-4 h-4"></i> {{ __('blog.newer') }}</a>
                    @endif
                    @if ($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:border-cyan-400">{{ __('blog.older') }} <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                    @endif
                </div>
            @endif
        @else
            <div class="text-center py-20">
                <div class="w-20 h-20 mx-auto mb-5 rounded-2xl bg-cyan-50 flex items-center justify-center">
                    <i data-lucide="pen-line" class="w-10 h-10 text-cyan-500"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-700 mb-2">{{ __('blog.empty_title') }}</h3>
                <p class="text-slate-500">{{ __('blog.empty_desc') }}</p>
                <a href="https://t.me/coderazat" target="_blank" rel="noopener" class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 btn-cyan text-sm font-semibold rounded-lg">
                    <i data-lucide="send" class="w-4 h-4"></i> @coderazat
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
