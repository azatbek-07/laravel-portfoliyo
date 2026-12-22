<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="UTF-8">
<title>Azatbek Ermalaev — CV</title>
<style>
    @page { margin: 12mm 0 12mm 0; }
    * { font-family: 'DejaVu Sans', sans-serif; }
    body { margin: 0; color: #1e293b; font-size: 9.5pt; line-height: 1.45; }
    .side { position: fixed; top: -12mm; left: 0; width: 66mm; height: 297mm; background: #0a192f; }
    .left { position: absolute; top: -2mm; left: 0; width: 50mm; padding: 0 7mm 0 9mm; color: #cbd5e1; }
    .right { margin-left: 66mm; padding: 0 12mm 0 10mm; }
    .photo { width: 34mm; height: 34mm; border-radius: 17mm; border: 1.2mm solid #00d4ff; }
    h1 { font-size: 21pt; margin: 0; color: #0a192f; line-height: 1.1; }
    .role { color: #0891b2; font-size: 11pt; font-weight: bold; margin: 2mm 0 0; }
    .lh { color: #00d4ff; font-size: 8.5pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.6pt; margin: 5.5mm 0 2mm; padding-bottom: 1mm; border-bottom: 0.3mm solid #1e3a5f; }
    .left p { margin: 0 0 1.2mm; font-size: 8.3pt; }
    .left a { color: #e2e8f0; text-decoration: none; }
    .muted { color: #94a3b8; }
    .bar { width: 50mm; height: 1.6mm; background: #1e3a5f; margin: 0.6mm 0 1.5mm; }
    .bar div { height: 1.6mm; background: #00d4ff; }
    .skill { font-size: 8.3pt; color: #e2e8f0; }
    .rh { color: #0a192f; font-size: 11pt; font-weight: bold; margin: 7mm 0 3mm; padding-bottom: 1.5mm; border-bottom: 0.5mm solid #00d4ff; }
    .item { margin-bottom: 3.5mm; page-break-inside: avoid; }
    .item-title { font-weight: bold; color: #0f172a; font-size: 10pt; }
    .item-meta { color: #0891b2; font-size: 8.3pt; }
    .item-desc { color: #475569; font-size: 8.8pt; margin-top: 0.8mm; }
    .tag { display: inline-block; margin-top: 1mm; background: #e0f7fc; color: #0e7490; font-size: 7.3pt; padding: 0.4mm 1.8mm; border-radius: 1mm; margin: 0.8mm 0.8mm 0 0; }
    .highlight { background: #f0fbfe; border-left: 1mm solid #00d4ff; padding: 2.5mm 3.5mm; margin-top: 4mm; color: #0f172a; font-size: 9pt; }
    .link { color: #0891b2; font-size: 8pt; text-decoration: none; }
</style>
</head>
<body>
<div class="side"></div>
<div class="left">
        <div style="text-align:center">
            <img class="photo" src="{{ public_path('images/rasmim3-cv.jpg') }}" alt="">
        </div>

        <div class="lh">{{ __('resume.contact') }}</div>
        <p><span class="muted">Web:</span> <a href="https://azatbek.uz">azatbek.uz</a></p>
        <p><span class="muted">Telegram:</span> <a href="https://t.me/{{ config('portfolio.telegram') }}">{{ '@' . config('portfolio.telegram') }}</a></p>
        <p><span class="muted">GitHub:</span> <a href="https://github.com/{{ config('portfolio.github') }}">{{ config('portfolio.github') }}</a></p>
        <p><span class="muted">Instagram:</span> {{ config('portfolio.instagram') }}</p>
        <p><span class="muted">{{ __('resume.channel') }}:</span> <a href="https://t.me/{{ config('portfolio.channel') }}">{{ '@' . config('portfolio.channel') }}</a></p>
        <p><span class="muted">{{ __('about.location_label') }}:</span> {{ __('about.location_value') }}</p>

        @foreach ($stack as $group => $items)
            <div class="lh">{{ $group }}</div>
            @foreach ($items as $tech)
                <div class="skill">{{ $tech['name'] }}</div>
                <div class="bar"><div style="width: {{ $tech['level'] }}%"></div></div>
            @endforeach
        @endforeach

        <div class="lh">{{ __('resume.languages') }}</div>
        <p>{{ __('resume.lang_list') }}</p>
</div>

<div class="right">
        <h1>Azatbek<br>Ermalaev</h1>
        <p class="role">Full Stack Developer · {{ __('resume.teacher') }}</p>

        <div class="rh">{{ __('resume.profile') }}</div>
        <div class="item-desc" style="font-size:9.2pt">{{ __('about.bio_text') }}</div>
        <div class="highlight">{{ __('resume.highlight') }}</div>

        <div class="rh">{{ __('about.experience') }}</div>
        @foreach ($timeline as $item)
            <div class="item">
                <div class="item-title">{{ $item->tr('title') }}</div>
                <div class="item-meta">{{ collect([$item->tr('organization'), $item->tr('period') ?: ($item->is_current ? __('about.now') : null)])->filter()->implode(' · ') }}</div>
                @if ($item->tr('description'))<div class="item-desc">{{ $item->tr('description') }}</div>@endif
            </div>
        @endforeach

        <div class="rh">{{ __('resume.projects') }}</div>
        @foreach ($projects as $project)
            <div class="item">
                <div class="item-title">{{ $project->translated_title }}</div>
                <div class="item-desc">{{ $project->translated_description }}</div>
                <div>@foreach ($project->techs ?? [] as $t)<span class="tag">{{ $t }}</span>@endforeach</div>
                <div>
                    @if ($project->has_live_demo)<a class="link" href="{{ $project->demo }}">{{ parse_url($project->demo, PHP_URL_HOST) }}</a>@endif
                    @if ($project->has_live_demo && $project->github) <span class="muted">·</span> @endif
                    @if ($project->github)<a class="link" href="{{ $project->github }}">{{ str_replace('https://', '', $project->github) }}</a>@endif
                </div>
            </div>
        @endforeach
</div>
</body>
</html>
