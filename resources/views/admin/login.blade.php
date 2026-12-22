<!DOCTYPE html>
<html lang="uz" class="h-full">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Kirish · Admin — AE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>

<body class="h-full bg-slate-950 text-slate-200 antialiased">
    <div class="min-h-full flex items-center justify-center px-6 py-12 relative overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-cyan-500/20 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 rounded-full bg-indigo-500/20 blur-3xl"></div>

        <div class="relative w-full max-w-sm">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-slate-900 ring-1 ring-cyan-500/30 text-2xl font-extrabold mb-4">
                    <span class="text-white">A</span><span class="text-cyan-400">E</span>
                </div>
                <h1 class="text-2xl font-bold text-white">Admin panel</h1>
                <p class="text-sm text-slate-500 mt-1">azatbek.uz boshqaruv paneli</p>
            </div>

            <form method="POST" action="{{ route('admin.login.attempt') }}"
                class="bg-slate-900/80 backdrop-blur border border-slate-800 rounded-2xl p-7 space-y-5 shadow-2xl">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="w-full rounded-xl bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5" for="password">Parol</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                        class="w-full rounded-xl bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm text-white focus:outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/20" />
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-400">
                    <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-950 text-cyan-500" /> Eslab qolish
                </label>

                @if ($errors->any())
                    <p class="text-sm text-rose-400">{{ $errors->first() }}</p>
                @endif

                <button class="w-full rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold py-2.5 text-sm transition-colors cursor-pointer">
                    Kirish
                </button>
            </form>
        </div>
    </div>
</body>

</html>
