@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'Loyihalar', 'value' => $stats['projects'], 'icon' => 'folder-kanban', 'route' => 'admin.projects.index', 'tone' => 'text-cyan-300 bg-cyan-500/10'],
            ['label' => 'Maqolalar', 'value' => $stats['posts'], 'sub' => $stats['published'] . ' ta chop etilgan', 'icon' => 'newspaper', 'route' => 'admin.posts.index', 'tone' => 'text-indigo-300 bg-indigo-500/10'],
            ['label' => "Blog ko'rishlar", 'value' => number_format($stats['views'], 0, '.', ' '), 'icon' => 'eye', 'route' => 'admin.posts.index', 'tone' => 'text-emerald-300 bg-emerald-500/10'],
            ['label' => 'Xabarlar', 'value' => $stats['messages'], 'sub' => $stats['unread'] . " ta o'qilmagan", 'icon' => 'inbox', 'route' => 'admin.messages.index', 'tone' => 'text-amber-300 bg-amber-500/10'],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        @foreach ($cards as $card)
            <a href="{{ route($card['route']) }}"
                class="group rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-slate-700 p-5 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-slate-400">{{ $card['label'] }}</span>
                    <span class="w-9 h-9 rounded-xl flex items-center justify-center {{ $card['tone'] }}">
                        <i data-lucide="{{ $card['icon'] }}" class="w-4.5 h-4.5"></i>
                    </span>
                </div>
                <p class="text-3xl font-bold text-white tabular-nums">{{ $card['value'] }}</p>
                @isset($card['sub'])<p class="text-xs text-slate-500 mt-1">{{ $card['sub'] }}</p>@endisset
            </a>
        @endforeach
    </div>

    <div class="flex flex-wrap gap-3 mb-8">
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-4 py-2.5 text-sm">
            <i data-lucide="pen-line" class="w-4 h-4"></i> Yangi maqola
        </a>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold px-4 py-2.5 text-sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Yangi loyiha
        </a>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <section class="rounded-2xl bg-slate-900/70 border border-slate-800">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
                <h2 class="font-semibold text-white">Oxirgi xabarlar</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-xs text-cyan-400 hover:text-cyan-300">Barchasi →</a>
            </div>
            <ul class="divide-y divide-slate-800">
                @forelse ($latestMessages as $m)
                    <li>
                        <a href="{{ route('admin.messages.show', $m) }}" class="flex items-start gap-3 px-5 py-3.5 hover:bg-slate-800/40">
                            <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 {{ $m->read_at ? 'bg-slate-700' : 'bg-cyan-400' }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm {{ $m->read_at ? 'text-slate-300' : 'text-white font-semibold' }} truncate">{{ $m->name }} — {{ $m->subject }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $m->message }}</p>
                            </div>
                            <span class="text-xs text-slate-600 shrink-0">{{ $m->created_at->diffForHumans() }}</span>
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-slate-500">Hozircha xabar yo'q</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-2xl bg-slate-900/70 border border-slate-800">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
                <h2 class="font-semibold text-white">Oxirgi maqolalar</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-xs text-cyan-400 hover:text-cyan-300">Barchasi →</a>
            </div>
            <ul class="divide-y divide-slate-800">
                @forelse ($latestPosts as $p)
                    <li>
                        <a href="{{ route('admin.posts.edit', $p) }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-800/40">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-white truncate">{{ $p->title }}</p>
                                <p class="text-xs text-slate-500">{{ $p->views }} ko'rish</p>
                            </div>
                            @include('admin.posts._status', ['post' => $p])
                        </a>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-slate-500">Hozircha maqola yo'q</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
