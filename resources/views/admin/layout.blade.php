<!DOCTYPE html>
<html lang="uz" class="h-full">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Dashboard') · Admin — AE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('head')
</head>

<body class="h-full bg-slate-950 text-slate-200 antialiased">
    @php
        $nav = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.analytics', 'match' => 'admin.analytics', 'icon' => 'chart-no-axes-combined', 'label' => 'Statistika'],
            ['route' => 'admin.projects.index', 'match' => 'admin.projects.*', 'icon' => 'folder-kanban', 'label' => 'Loyihalar'],
            ['route' => 'admin.posts.index', 'match' => 'admin.posts.*', 'icon' => 'newspaper', 'label' => 'Blog'],
            ['route' => 'admin.timeline.index', 'match' => 'admin.timeline.*', 'icon' => 'milestone', 'label' => 'Timeline'],
            ['route' => 'admin.testimonials.index', 'match' => 'admin.testimonials.*', 'icon' => 'message-square-quote', 'label' => 'Fikrlar'],
            ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'icon' => 'inbox', 'label' => 'Xabarlar'],
        ];
        $unreadCount = \App\Models\ContactMessage::unread()->count();
    @endphp

    <div class="min-h-full lg:flex">
        {{-- SIDEBAR --}}
        <aside id="admin-sidebar"
            class="hidden lg:flex lg:w-64 lg:shrink-0 flex-col bg-slate-900/80 border-r border-slate-800 lg:min-h-screen fixed lg:sticky top-0 inset-x-0 lg:inset-auto z-40 lg:h-screen">
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-extrabold tracking-tight">
                    <span class="text-white">A</span><span class="text-cyan-400">E</span>
                    <span class="ml-2 text-xs font-semibold uppercase tracking-widest text-slate-500">Admin</span>
                </a>
                <button type="button" onclick="document.getElementById('admin-sidebar').classList.add('hidden')"
                    class="lg:hidden text-slate-400 hover:text-white"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $active ? 'bg-cyan-500/10 text-cyan-300 ring-1 ring-cyan-500/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4.5 h-4.5"></i>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @if ($item['icon'] === 'inbox' && $unreadCount)
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-cyan-500 text-slate-950">{{ $unreadCount }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-3 border-t border-slate-800 space-y-1">
                <a href="{{ route('home') }}" target="_blank"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-400 hover:text-white hover:bg-slate-800/60">
                    <i data-lucide="external-link" class="w-4.5 h-4.5"></i> Saytni ochish
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-400 hover:text-rose-300 hover:bg-rose-500/10 cursor-pointer">
                        <i data-lucide="log-out" class="w-4.5 h-4.5"></i> Chiqish
                    </button>
                </form>
                <p class="px-3 pt-2 text-xs text-slate-600 truncate">{{ auth()->user()->email }}</p>
            </div>
        </aside>

        {{-- MAIN --}}
        <div class="flex-1 min-w-0">
            <header class="h-16 sticky top-0 z-30 flex items-center gap-4 px-5 lg:px-10 bg-slate-950/80 backdrop-blur border-b border-slate-800">
                <button type="button" onclick="document.getElementById('admin-sidebar').classList.remove('hidden')"
                    class="lg:hidden text-slate-400 hover:text-white"><i data-lucide="menu" class="w-6 h-6"></i></button>
                <h1 class="text-lg font-bold text-white truncate">@yield('title', 'Dashboard')</h1>
                <div class="ml-auto flex items-center gap-2">@yield('actions')</div>
            </header>

            <main class="px-5 lg:px-10 py-8 max-w-7xl">
                @if (session('success'))
                    <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                        <i data-lucide="check-circle-2" class="w-4.5 h-4.5 shrink-0"></i> {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
                        <p class="font-semibold mb-1">Formada xatolar bor:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('submit', (e) => {
            const msg = e.target.dataset.confirm;
            if (msg && !confirm(msg)) e.preventDefault();
        });
    </script>
    @stack('scripts')
</body>

</html>
