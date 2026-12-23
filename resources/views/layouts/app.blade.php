<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', __('meta.title'))</title>
    @php
        $seoTitle = trim($__env->yieldContent('title', __('meta.title')));
        $seoDescription = trim($__env->yieldContent('meta_description', __('meta.description')));
        $seoImage = trim($__env->yieldContent('og_image', asset('images/og-default.png')));
        $seoUrl = url()->current();
        $ogLocales = ['uz' => 'uz_UZ', 'ru' => 'ru_RU', 'en' => 'en_US', 'kaa' => 'uz_UZ'];
    @endphp
    <meta name="description" content="{!! $seoDescription !!}" />
    <meta name="author" content="Azatbek Ermalaev" />
    <link rel="canonical" href="{{ $seoUrl }}" />
    <meta name="theme-color" content="#0a192f" />

    <meta property="og:site_name" content="Azatbek Ermalaev" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:title" content="{!! $seoTitle !!}" />
    <meta property="og:description" content="{!! $seoDescription !!}" />
    <meta property="og:url" content="{{ $seoUrl }}" />
    <meta property="og:image" content="{!! $seoImage !!}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:locale" content="{{ $ogLocales[app()->getLocale()] ?? 'uz_UZ' }}" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{!! $seoTitle !!}" />
    <meta name="twitter:description" content="{!! $seoDescription !!}" />
    <meta name="twitter:image" content="{!! $seoImage !!}" />

    <link rel="alternate" type="application/rss+xml" title="Azatbek Ermalaev — Blog" href="{{ route('blog.feed') }}" />

    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Azatbek Ermalaev',
            'url' => url('/'),
            'image' => asset('images/rasmim3.jpg'),
            'jobTitle' => ['Full Stack Developer', 'Programming Teacher'],
            'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => 'Samarkand State University'],
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Samarkand', 'addressCountry' => 'UZ'],
            'sameAs' => ['https://github.com/azatbek-07', 'https://t.me/A_z_a_t_b_e_k', 'https://instagram.com/ermalaev_azatbek', 'https://t.me/coderazat'],
            'knowsAbout' => ['Laravel', 'PHP', 'JavaScript', 'MySQL', 'Tailwind CSS', 'Telegram Bot API'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
    </script>
    @stack('head')
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2" />
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=2" />
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2" />
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

        * {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }

        /* Navy rang asosiy */
        .bg-navy {
            background-color: #0a192f;
        }

        .bg-navy-light {
            background-color: #112240;
        }

        .bg-navy-lighter {
            background-color: #1a365d;
        }

        .text-navy {
            color: #0a192f;
        }

        .border-navy {
            border-color: #1a365d;
        }

        /* Cyan rang accent */
        .text-cyan {
            color: #00d4ff;
        }

        .bg-cyan {
            background-color: #00d4ff;
        }

        .bg-cyan-light {
            background-color: #e6f9ff;
        }

        .border-cyan {
            border-color: #00d4ff;
        }

        .hover-bg-cyan:hover {
            background-color: #00d4ff;
        }

        .hover-text-cyan:hover {
            color: #00d4ff;
        }

        /* Gradient cyan dan navy ga */
        .text-gradient-cyan {
            background: linear-gradient(135deg, #00d4ff, #0a192f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bg-gradient-cyan-navy {
            background: linear-gradient(135deg, #00d4ff, #0a192f);
        }

        .bg-grid-cyan {
            background-image:
                linear-gradient(rgba(0, 212, 255, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 212, 255, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
        }

        .hover-effect {
            transition: all 0.3s ease;
        }

        .hover-effect:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 212, 255, 0.15);
        }

        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #00d4ff;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .badge-cyan {
            background: rgba(0, 212, 255, 0.12);
            color: #00d4ff;
            padding: 6px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .icon-box-cyan {
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 212, 255, 0.2);
        }

        .icon-box-cyan:hover {
            background: #00d4ff;
            color: #0a192f;
            border-color: #00d4ff;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 212, 255, 0.25);
        }

        .card-cyan {
            background: white;
            border: 1px solid rgba(0, 212, 255, 0.15);
            transition: all 0.3s ease;
        }

        .card-cyan:hover {
            border-color: #00d4ff;
            box-shadow: 0 12px 40px rgba(0, 212, 255, 0.08);
        }

        .btn-cyan {
            background: #00d4ff;
            color: #0a192f;
            transition: all 0.3s ease;
        }

        .btn-cyan:hover {
            background: #0a192f;
            color: #00d4ff;
            box-shadow: 0 8px 30px rgba(0, 212, 255, 0.2);
        }

        .btn-outline-cyan {
            border: 1.5px solid #00d4ff;
            color: #00d4ff;
            transition: all 0.3s ease;
        }

        .btn-outline-cyan:hover {
            background: #00d4ff;
            color: #0a192f;
            box-shadow: 0 8px 30px rgba(0, 212, 255, 0.2);
        }

        .footer-link-cyan {
            transition: all 0.2s ease;
        }

        .footer-link-cyan:hover {
            color: #00d4ff;
            transform: translateX(4px);
        }

        .glow-text {
            text-shadow: 0 0 30px rgba(0, 212, 255, 0.1);
        }

        .divider-cyan {
            background: linear-gradient(90deg, transparent, #00d4ff, transparent);
            height: 1px;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0a192f;
        }

        ::-webkit-scrollbar-thumb {
            background: #00d4ff;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #00b8d4;
        }

        /* ========================================== */
        /* DARK MODE OVERRIDES (html.dark)            */
        /* ========================================== */
        html.dark body {
            background-color: #0a192f !important;
            color: #e2e8f0 !important;
        }

        html.dark nav {
            background-color: rgba(10, 25, 47, 0.92) !important;
            border-color: rgba(0, 212, 255, 0.15) !important;
        }

        html.dark #mobile-menu {
            background-color: #0f213c !important;
            border-color: rgba(0, 212, 255, 0.15) !important;
        }

        html.dark .text-navy {
            color: #ffffff !important;
        }

        html.dark footer .text-navy {
            color: #0a192f !important;
        }

        html.dark main section,
        html.dark main article {
            background-image: linear-gradient(to bottom right, #0a192f, #0f172a, #112240) !important;
        }

        /* Cards & Containers in Dark Mode */
        html.dark main .bg-white,
        html.dark main .bg-white\/90,
        html.dark main .bg-white\/80 {
            background-color: rgba(17, 34, 64, 0.88) !important;
            border-color: rgba(51, 65, 85, 0.7) !important;
            box-shadow: 0 15px 30px -10px rgba(2, 6, 23, 0.6) !important;
        }

        html.dark main .bg-white\/40 {
            background-color: rgba(17, 34, 64, 0.45) !important;
            border-color: rgba(71, 85, 105, 0.6) !important;
        }

        /* Dropdowns & Buttons in Navbar */
        html.dark .lang-dropdown-btn,
        html.dark .theme-toggle-btn {
            background-color: #112240 !important;
            border-color: #1e3a5f !important;
            color: #e2e8f0 !important;
        }

        html.dark .lang-dropdown-menu {
            background-color: #112240 !important;
            border-color: #1e3a5f !important;
            box-shadow: 0 20px 25px -5px rgba(2, 6, 23, 0.7) !important;
        }

        html.dark .lang-dropdown-menu a {
            color: #cbd5e1 !important;
        }

        html.dark .lang-dropdown-menu a:hover {
            background-color: rgba(0, 212, 255, 0.12) !important;
            color: #00d4ff !important;
        }

        /* Typography in Dark Mode */
        html.dark .text-slate-800,
        html.dark .text-gray-800 {
            color: #f8fafc !important;
        }

        html.dark .text-slate-700,
        html.dark .text-gray-700 {
            color: #e2e8f0 !important;
        }

        html.dark .text-slate-600,
        html.dark .text-gray-600 {
            color: #94a3b8 !important;
        }

        html.dark .text-slate-500 {
            color: #94a3b8 !important;
        }

        html.dark .nav-link.active {
            color: #00d4ff !important;
        }

        /* Subtle backgrounds, tags, inputs, progress bars */
        html.dark main .bg-slate-50\/60 {
            background-color: rgba(17, 34, 64, 0.6) !important;
        }

        html.dark main .border-slate-200\/70 {
            border-color: rgba(30, 58, 95, 0.8) !important;
        }

        html.dark main .bg-cyan-50\/80,
        html.dark main .border-cyan-100 {
            border-color: rgba(0, 212, 255, 0.2) !important;
        }

        html.dark main .bg-slate-50 {
            background-color: #0a192f !important;
            border-color: #1e3a5f !important;
            color: #f1f5f9 !important;
        }

        html.dark main .bg-slate-100 {
            background-color: #1e293b !important;
            color: #e2e8f0 !important;
        }

        html.dark main .border-slate-100,
        html.dark main .border-slate-200 {
            border-color: #1e293b !important;
        }

        html.dark main .bg-cyan-50,
        html.dark main .bg-cyan-50\/80 {
            background-color: rgba(0, 212, 255, 0.12) !important;
            border-color: rgba(0, 212, 255, 0.25) !important;
            color: #38bdf8 !important;
        }

        html.dark main .from-cyan-50.to-blue-50 {
            background-image: linear-gradient(to right, rgba(6, 182, 212, 0.12), rgba(37, 99, 235, 0.12)) !important;
            border-color: rgba(6, 182, 212, 0.25) !important;
        }
    </style>
</head>

<body class="bg-white text-gray-800">

    @php
        $currentLocale = app()->getLocale();
        $locales = [
            'uz'  => ['label' => "O'Z", 'flag' => 'images/flags/uz.svg',  'name' => "O'zbekcha"],
            'kaa' => ['label' => 'QQ',  'flag' => 'images/flags/kaa.svg', 'name' => 'Qaraqalpaqsha'],
            'ru'  => ['label' => 'РУ',  'flag' => 'images/flags/ru.svg',  'name' => 'Русский'],
            'en'  => ['label' => 'EN',  'flag' => 'images/flags/en.svg',  'name' => 'English'],
        ];
    @endphp

    <nav class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-cyan/10">

        <div class="max-w-6xl mx-auto px-6 lg:px-8">

            <div class="flex justify-between items-center h-16">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">
                    <span class="text-navy">A</span>
                    <span class="text-cyan">E</span>
                </a>

                {{-- DESKTOP MENU --}}
                <div class="hidden md:flex items-center space-x-7">

                    <a href="{{ route('home') }}"
                        class="nav-link {{ request()->routeIs('home') ? 'active text-cyan' : 'text-gray-600' }} text-sm font-semibold">
                        {{ __('nav.home') }}
                    </a>

                    <a href="{{ route('about') }}"
                        class="nav-link {{ request()->routeIs('about') ? 'active text-cyan' : 'text-gray-600' }} text-sm font-medium">
                        {{ __('nav.about') }}
                    </a>

                    <a href="{{ route('projects') }}"
                        class="nav-link {{ request()->routeIs('projects') ? 'active text-cyan' : 'text-gray-600' }} text-sm font-medium">
                        {{ __('nav.projects') }}
                    </a>

                    <a href="{{ route('services') }}"
                        class="nav-link {{ request()->routeIs('services') ? 'active text-cyan' : 'text-gray-600' }} text-sm font-medium">
                        {{ __('nav.services') }}
                    </a>

                    <a href="{{ route('blog.index') }}"
                        class="nav-link {{ request()->routeIs('blog.*') ? 'active text-cyan' : 'text-gray-600' }} text-sm font-medium">
                        {{ __('nav.blog') }}
                    </a>

                    {{-- LANGUAGE DROPDOWN (DESKTOP) --}}
                    @php
                        $activeLang = $locales[$currentLocale] ?? $locales['uz'];
                    @endphp
                    <div class="relative lang-dropdown">
                        <button type="button"
                            class="lang-dropdown-btn inline-flex items-center gap-2 px-3.5 py-2 bg-slate-50 hover:bg-cyan-50/60 border border-slate-200 hover:border-cyan-400 rounded-xl text-xs font-semibold text-slate-700 transition-all shadow-sm cursor-pointer">
                            <img src="{{ asset($activeLang['flag']) }}" alt="{{ $activeLang['name'] }}" class="w-5 h-3.5 rounded-xs object-cover border border-slate-200/80 shrink-0" />
                            <span>{{ $activeLang['name'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lang-chevron text-slate-400 transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div class="lang-dropdown-menu hidden absolute right-0 mt-2 w-44 bg-white border border-slate-200/80 rounded-xl shadow-xl shadow-slate-200/60 py-1.5 z-50 overflow-hidden">
                            @foreach ($locales as $code => $lang)
                                @if ($currentLocale !== $code)
                                    <a href="{{ route('lang.switch', $code) }}"
                                        class="flex items-center justify-between px-3.5 py-2.5 text-xs font-medium text-slate-700 hover:bg-cyan-50/70 hover:text-cyan-600 transition-colors">
                                        <span class="flex items-center gap-2.5">
                                            <img src="{{ asset($lang['flag']) }}" alt="{{ $lang['name'] }}" class="w-5 h-3.5 rounded-xs object-cover border border-slate-200/80 shrink-0" />
                                            <span>{{ $lang['name'] }}</span>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    {{-- THEME TOGGLE (DESKTOP) --}}
                    <button type="button" onclick="toggleTheme()" aria-label="Toggle theme"
                        class="theme-toggle-btn w-9 h-9 inline-flex items-center justify-center rounded-xl bg-slate-50 hover:bg-cyan-50/60 border border-slate-200 hover:border-cyan-400 text-slate-700 transition-all shadow-sm cursor-pointer">
                        <svg class="theme-icon-sun hidden w-4 h-4 text-amber-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                        </svg>
                        <svg class="theme-icon-moon w-4 h-4 text-slate-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                    </button>

                    <a href="{{ route('contact') }}" class="px-5 py-2 btn-cyan text-sm font-semibold rounded-lg">
                        {{ __('nav.contact') }}
                    </a>

                </div>

                {{-- MOBILE CONTROLS (THEME + LANG DROPDOWN + TOGGLE) --}}
                <div class="flex md:hidden items-center gap-2">
                    <button type="button" onclick="toggleTheme()" aria-label="Toggle theme"
                        class="theme-toggle-btn w-8 h-8 inline-flex items-center justify-center rounded-lg bg-slate-50 border border-slate-200 text-slate-700 shadow-sm">
                        <svg class="theme-icon-sun hidden w-4 h-4 text-amber-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                        </svg>
                        <svg class="theme-icon-moon w-4 h-4 text-slate-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                    </button>
                    <div class="relative lang-dropdown">
                        <button type="button"
                            class="lang-dropdown-btn inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-semibold text-slate-700 shadow-sm">
                            <img src="{{ asset($activeLang['flag']) }}" alt="{{ $activeLang['name'] }}" class="w-4 h-3 rounded-xs object-cover border border-slate-200/80 shrink-0" />
                            <span>{{ $activeLang['label'] }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lang-chevron text-slate-400 transition-transform duration-200">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div class="lang-dropdown-menu hidden absolute right-0 mt-2 w-40 bg-white border border-slate-200/80 rounded-xl shadow-xl py-1.5 z-50 overflow-hidden">
                            @foreach ($locales as $code => $lang)
                                @if ($currentLocale !== $code)
                                    <a href="{{ route('lang.switch', $code) }}"
                                        class="flex items-center justify-between px-3 py-2 text-xs font-medium text-slate-700 hover:bg-cyan-50/70 hover:text-cyan-600 transition-colors">
                                        <span class="flex items-center gap-2">
                                            <img src="{{ asset($lang['flag']) }}" alt="{{ $lang['name'] }}" class="w-4 h-3 rounded-xs object-cover border border-slate-200/80 shrink-0" />
                                            <span>{{ $lang['name'] }}</span>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <button id="menu-btn" type="button"
                        class="flex items-center justify-center w-10 h-10 text-gray-700 hover:text-cyan transition"
                        aria-label="Menu" aria-expanded="false">
                        <i data-lucide="menu" id="menu-icon" class="w-6 h-6"></i>
                    </button>
                </div>

            </div>

        </div>

        {{-- MOBILE MENU --}}
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-cyan/10 shadow-lg">

            <div class="px-6 py-5 space-y-2">

                <a href="{{ route('home') }}" class="block py-3 px-3 rounded-lg text-sm font-semibold
                {{ request()->routeIs('home') ? 'bg-cyan/10 text-cyan' : 'text-gray-600' }}">
                    {{ __('nav.home') }}
                </a>

                <a href="{{ route('about') }}" class="block py-3 px-3 rounded-lg text-sm font-medium
                {{ request()->routeIs('about') ? 'bg-cyan/10 text-cyan' : 'text-gray-600' }}">
                    {{ __('nav.about') }}
                </a>

                <a href="{{ route('projects') }}" class="block py-3 px-3 rounded-lg text-sm font-medium
                {{ request()->routeIs('projects') ? 'bg-cyan/10 text-cyan' : 'text-gray-600' }}">
                    {{ __('nav.projects') }}
                </a>

                <a href="{{ route('services') }}" class="block py-3 px-3 rounded-lg text-sm font-medium
                {{ request()->routeIs('services') ? 'bg-cyan/10 text-cyan' : 'text-gray-600' }}">
                    {{ __('nav.services') }}
                </a>

                <a href="{{ route('blog.index') }}" class="block py-3 px-3 rounded-lg text-sm font-medium
                {{ request()->routeIs('blog.*') ? 'bg-cyan/10 text-cyan' : 'text-gray-600' }}">
                    {{ __('nav.blog') }}
                </a>

                <a href="{{ route('contact') }}" class="block py-3 px-3 rounded-lg text-sm font-semibold
                {{ request()->routeIs('contact') ? 'bg-cyan/10 text-cyan' : 'text-cyan' }}">
                    {{ __('nav.contact') }}
                </a>

            </div>

        </div>

    </nav>
    @if(session('success'))
        <div class="mx-auto mt-20 max-w-6xl px-6 lg:px-8">
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-700 text-sm font-medium shadow-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-cyan/10 bg-navy text-white">
        <div class="max-w-6xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-3 gap-12">
                <div>
                    <div class="text-2xl font-extrabold mb-4">
                        <span class="text-navy bg-white px-2 py-1 rounded">A</span>
                        <span class="text-cyan">E</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed max-w-xs">
                        {{ __('footer.bio') }}
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-semibold text-cyan uppercase tracking-wider mb-5">{{ __('footer.pages') }}</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}"
                                class="footer-link-cyan text-sm text-gray-400 hover:text-cyan transition-colors">{{ __('footer.home_page') }}</a></li>
                        <li><a href="{{ route('about') }}"
                                class="footer-link-cyan text-sm text-gray-400 hover:text-cyan transition-colors">{{ __('footer.about') }}</a></li>
                        <li><a href="{{ route('projects') }}"
                                class="footer-link-cyan text-sm text-gray-400 hover:text-cyan transition-colors">{{ __('footer.my_projects') }}</a>
                        </li>
                        <li><a href="{{ route('services') }}"
                                class="footer-link-cyan text-sm text-gray-400 hover:text-cyan transition-colors">{{ __('nav.services') }}</a>
                        </li>
                        <li><a href="{{ route('blog.index') }}"
                                class="footer-link-cyan text-sm text-gray-400 hover:text-cyan transition-colors">{{ __('nav.blog') }}</a>
                        </li>
                        <li><a href="{{ route('contact') }}"
                                class="footer-link-cyan text-sm text-gray-400 hover:text-cyan transition-colors">{{ __('footer.contact') }}</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold text-cyan uppercase tracking-wider mb-5">{{ __('footer.connect') }}</h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="https://t.me/A_z_a_t_b_e_k" target="_blank"
                                class="footer-link-cyan flex items-center space-x-2 text-sm text-gray-400 hover:text-cyan transition-colors">
                                <span>@A_z_a_t_b_e_k</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://instagram.com/ermalaev_azatbek" target="_blank"
                                class="footer-link-cyan flex items-center space-x-2 text-sm text-gray-400 hover:text-cyan transition-colors">
                                <span>ermalaev_azatbek</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://github.com/azatbek-07" target="_blank"
                                class="footer-link-cyan flex items-center space-x-2 text-sm text-gray-400 hover:text-cyan transition-colors">
                                <span>azatbek-07</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-12 pt-8 border-t border-cyan/10 flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0">
                <p class="text-xs text-gray-500">© {{ date('Y') }} Azatbek Ermalaev. {{ __('footer.rights') }}</p>
                <div class="flex items-center space-x-6 text-xs text-gray-500">
                    <a href="{{ route('about') }}" class="footer-link-cyan hover:text-cyan transition-colors">{{ __('nav.about') }}</a>
                    <a href="{{ route('projects') }}"
                        class="footer-link-cyan hover:text-cyan transition-colors">{{ __('nav.projects') }}</a>
                    <a href="{{ route('contact') }}" class="footer-link-cyan hover:text-cyan transition-colors">{{ __('nav.contact') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function syncThemeIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            document.querySelectorAll('.theme-icon-sun').forEach(el => el.classList.toggle('hidden', !isDark));
            document.querySelectorAll('.theme-icon-moon').forEach(el => el.classList.toggle('hidden', isDark));
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncThemeIcons();
        }

        document.addEventListener('DOMContentLoaded', () => {
            syncThemeIcons();
            const menuBtn = document.getElementById('menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });

                const mobileLinks = mobileMenu.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        mobileMenu.classList.add('hidden');
                    });
                });
            }

            const nav = document.querySelector('nav');
            if (nav) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 50) {
                        nav.classList.add('shadow-lg');
                    } else {
                        nav.classList.remove('shadow-lg');
                    }
                });
            }

            // Language dropdowns
            const dropdowns = document.querySelectorAll('.lang-dropdown');
            dropdowns.forEach(dropdown => {
                const btn = dropdown.querySelector('.lang-dropdown-btn');
                const menu = dropdown.querySelector('.lang-dropdown-menu');
                const chevron = dropdown.querySelector('.lang-chevron');

                if (btn && menu) {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const isHidden = menu.classList.contains('hidden');

                        // Close all dropdowns first
                        document.querySelectorAll('.lang-dropdown-menu').forEach(m => m.classList.add('hidden'));
                        document.querySelectorAll('.lang-chevron').forEach(c => c.classList.remove('rotate-180'));

                        if (isHidden) {
                            menu.classList.remove('hidden');
                            if (chevron) chevron.classList.add('rotate-180');
                        }
                    });
                }
            });

            document.addEventListener('click', () => {
                document.querySelectorAll('.lang-dropdown-menu').forEach(m => m.classList.add('hidden'));
                document.querySelectorAll('.lang-chevron').forEach(c => c.classList.remove('rotate-180'));
            });
        });
    </script>
</body>

</html>
