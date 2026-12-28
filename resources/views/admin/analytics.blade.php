@extends('admin.layout')

@section('title', 'Statistika')

@section('actions')
    <div class="flex rounded-xl bg-slate-900 border border-slate-800 p-1 text-xs font-semibold">
        @foreach ($periods as $d => $label)
            <a href="{{ route('admin.analytics', ['days' => $d]) }}"
                class="px-2.5 py-1.5 rounded-lg {{ $days === $d ? 'bg-cyan-500 text-slate-950' : 'text-slate-400 hover:text-white' }}">{{ $label }}</a>
        @endforeach
    </div>
@endsection

@section('content')
    @php
        $n = fn ($v) => number_format((int) $v, 0, '.', ' ');
        $srcIcon = [
            'Telegram' => 'send', 'Instagram' => 'camera', 'Facebook' => 'thumbs-up', 'Google' => 'search', 'Yandex' => 'search',
            'Bing' => 'search', 'GitHub' => 'git-branch', 'LinkedIn' => 'briefcase', 'YouTube' => 'play', 'X (Twitter)' => 'at-sign',
            'To‘g‘ridan-to‘g‘ri' => 'mouse-pointer-click', 'Rezyume' => 'file-text', 'Bot' => 'bot', 'algor.uz' => 'code',
        ];
        $deviceLabel = ['mobile' => 'Telefon', 'desktop' => 'Kompyuter', 'tablet' => 'Planshet'];
        $flag = fn ($cc) => $cc && strlen($cc) === 2 ? implode('', array_map(fn ($c) => mb_chr(0x1F1E6 + ord($c) - 65), str_split(strtoupper($cc)))) : '🌐';
        $cards = [
            ['Tashrifchilar', $totals['visitors'], 'users', 'text-cyan-300 bg-cyan-500/10', 'Har kuni alohida hisoblanadi'],
            ['Ko‘rishlar', $totals['views'], 'eye', 'text-indigo-300 bg-indigo-500/10', 'Ochilgan sahifalar soni'],
            ['Bugun', $totals['today'], 'calendar-check', 'text-emerald-300 bg-emerald-500/10', 'Bugungi tashrifchilar'],
            ['Davlatlar', $totals['countries'], 'globe', 'text-amber-300 bg-amber-500/10', 'Qancha davlatdan'],
        ];
        $maxDay = max(1, $series->max('views'));
    @endphp

    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        @foreach ($cards as [$label, $value, $icon, $tone, $sub])
            <div class="rounded-2xl bg-slate-900/70 border border-slate-800 p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm text-slate-400">{{ $label }}</span>
                    <span class="w-9 h-9 rounded-xl flex items-center justify-center {{ $tone }}"><i data-lucide="{{ $icon }}" class="w-4.5 h-4.5"></i></span>
                </div>
                <p class="text-3xl font-bold text-white tabular-nums">{{ $n($value) }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $sub }}</p>
            </div>
        @endforeach
    </div>

    {{-- Kunlik grafik --}}
    @if ($days > 1)
        <section class="rounded-2xl bg-slate-900/70 border border-slate-800 p-5 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-white">Kunlik ko‘rishlar</h2>
                <div class="flex gap-4 text-xs text-slate-400">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-cyan-500/40"></span>Ko‘rishlar</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-cyan-400"></span>Tashrifchilar</span>
                </div>
            </div>
            <div class="flex items-end gap-[2px] h-40">
                @foreach ($series as $p)
                    <div class="group relative flex-1 h-full flex items-end" title="{{ \Carbon\Carbon::parse($p['date'])->format('d.m') }}: {{ $p['visitors'] }} tashrifchi, {{ $p['views'] }} ko‘rish">
                        <div class="w-full rounded-t bg-cyan-500/30 relative" style="height: {{ max(2, $p['views'] / $maxDay * 100) }}%">
                            <div class="absolute bottom-0 inset-x-0 rounded-t bg-cyan-400" style="height: {{ $p['views'] ? $p['visitors'] / $p['views'] * 100 : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between mt-2 text-[11px] text-slate-500">
                <span>{{ \Carbon\Carbon::parse($series->first()['date'])->format('d.m') }}</span>
                <span>{{ \Carbon\Carbon::parse($series->last()['date'])->format('d.m') }}</span>
            </div>
        </section>
    @endif

    @php
        $panel = function (string $title, string $icon, $rows, callable $label) use ($n) {
            $max = max(1, $rows->max('visitors'));
            return compact('title', 'icon', 'rows', 'label', 'max');
        };
        $panels = [
            $panel('Qayerdan kelishdi', 'share-2', $sources, fn ($r) => '<i data-lucide="' . ($srcIcon[$r->name] ?? 'link') . '" class="w-4 h-4 text-slate-400"></i>' . e($r->name)),
            $panel('Davlatlar', 'globe', $countries, fn ($r) => $flag($r->country_code) . ' ' . e($r->name)),
            $panel('Shaharlar', 'map-pin', $cities, fn ($r) => $flag($r->country_code) . ' ' . e($r->name)),
            $panel('Sahifalar', 'file', $pages, fn ($r) => '<span class="font-mono text-xs">' . e($r->name) . '</span>'),
            $panel('Qurilmalar', 'smartphone', $devices, fn ($r) => e($deviceLabel[$r->name] ?? $r->name)),
            $panel('Brauzerlar', 'compass', $browsers, fn ($r) => e($r->name)),
            $panel('Operatsion tizim', 'monitor', $oses, fn ($r) => e($r->name)),
        ];
    @endphp

    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        @foreach ($panels as $p)
            <section class="rounded-2xl bg-slate-900/70 border border-slate-800">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
                    <h2 class="flex items-center gap-2 font-semibold text-white"><i data-lucide="{{ $p['icon'] }}" class="w-4.5 h-4.5 text-cyan-400"></i>{{ $p['title'] }}</h2>
                    <span class="text-xs text-slate-500">tashrifchi · ko‘rish</span>
                </div>
                <ul class="p-3 space-y-1">
                    @forelse ($p['rows'] as $r)
                        <li class="relative rounded-lg overflow-hidden">
                            <div class="absolute inset-y-0 left-0 bg-cyan-500/10" style="width: {{ $r->visitors / $p['max'] * 100 }}%"></div>
                            <div class="relative flex items-center gap-2 px-3 py-2 text-sm">
                                <span class="flex-1 min-w-0 truncate flex items-center gap-2 text-slate-200">{!! ($p['label'])($r) !!}</span>
                                <span class="font-semibold text-white tabular-nums">{{ $n($r->visitors) }}</span>
                                <span class="w-12 text-right text-xs text-slate-500 tabular-nums">{{ $n($r->views) }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="px-3 py-6 text-center text-sm text-slate-500">Hozircha ma’lumot yo‘q</li>
                    @endforelse
                </ul>
            </section>
        @endforeach

        {{-- Kuzatiladigan havolalar --}}
        <section class="rounded-2xl bg-slate-900/70 border border-slate-800">
            <div class="px-5 py-4 border-b border-slate-800">
                <h2 class="flex items-center gap-2 font-semibold text-white"><i data-lucide="link" class="w-4.5 h-4.5 text-cyan-400"></i>Kuzatiladigan havolalar</h2>
                <p class="text-xs text-slate-500 mt-1">Saytni qayerga qo‘ysangiz, shu havolani ishlating — manba aniq ko‘rinadi.</p>
            </div>
            <ul class="p-3 space-y-1">
                @foreach ($links as $label => $ref)
                    @php $url = rtrim(config('app.url'), '/') . '/?ref=' . $ref; @endphp
                    <li class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-slate-800/50">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-slate-200">{{ $label }}</p>
                            <p class="text-xs font-mono text-cyan-300/80 truncate">{{ $url }}</p>
                        </div>
                        <button type="button" data-copy="{{ $url }}" class="shrink-0 rounded-lg p-2 text-slate-400 hover:text-white hover:bg-slate-700" title="Nusxa olish"><i data-lucide="copy" class="w-4 h-4"></i></button>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    {{-- Oxirgi tashriflar --}}
    <section class="rounded-2xl bg-slate-900/70 border border-slate-800 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-800"><h2 class="flex items-center gap-2 font-semibold text-white"><i data-lucide="activity" class="w-4.5 h-4.5 text-cyan-400"></i>Oxirgi tashriflar</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-slate-500 text-left">
                    <tr><th class="px-5 py-2.5 font-medium">Vaqt</th><th class="px-3 py-2.5 font-medium">Joy</th><th class="px-3 py-2.5 font-medium">Manba</th><th class="px-3 py-2.5 font-medium">Sahifa</th><th class="px-3 py-2.5 font-medium">Qurilma</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($latest as $v)
                        <tr class="hover:bg-slate-800/30">
                            <td class="px-5 py-2.5 whitespace-nowrap text-slate-400" title="{{ $v->created_at->format('d.m.Y H:i:s') }}">{{ $v->created_at->diffForHumans() }}</td>
                            <td class="px-3 py-2.5 whitespace-nowrap">{{ $v->flag }} {{ $v->city ?: ($v->country ?: 'Noma’lum') }}</td>
                            <td class="px-3 py-2.5 whitespace-nowrap text-slate-200">{{ $v->source }}@if ($v->campaign)<span class="text-xs text-slate-500"> · {{ $v->campaign }}</span>@endif</td>
                            <td class="px-3 py-2.5 font-mono text-xs text-slate-300 max-w-[220px] truncate">{{ $v->path }}</td>
                            <td class="px-3 py-2.5 whitespace-nowrap text-slate-400">{{ $deviceLabel[$v->device] ?? $v->device }} · {{ $v->browser }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Hozircha tashrif yo‘q. Statistika shu kundan boshlab yig‘iladi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <p class="mt-4 text-xs text-slate-600">IP manzillar saqlanmaydi. Botlar va admin tashriflari hisobga olinmaydi. Joylashuv: <a href="https://db-ip.com" class="underline" target="_blank" rel="noopener">IP Geolocation by DB-IP</a>.</p>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-copy]').forEach((b) => b.addEventListener('click', async () => {
            try { await navigator.clipboard.writeText(b.dataset.copy); } catch (e) { prompt('Nusxa oling:', b.dataset.copy); return; }
            const old = b.innerHTML; b.innerHTML = '✓'; setTimeout(() => (b.innerHTML = old), 1200);
        }));
    </script>
@endpush
