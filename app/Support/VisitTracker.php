<?php

namespace App\Support;

use App\Models\Visit;
use Illuminate\Http\Request;
use MaxMind\Db\Reader;
use Throwable;

class VisitTracker
{
    public const DIRECT = 'To‘g‘ridan-to‘g‘ri';

    /** utm_source / ref qiymatlari va referrer domenlari → chiroyli nom */
    private const SOURCES = [
        'Telegram' => ['tg', 'telegram', 't.me', 'telegram.org', 'web.telegram.org', 'telegram.me'],
        'Instagram' => ['ig', 'insta', 'instagram', 'instagram.com', 'l.instagram.com'],
        'Facebook' => ['fb', 'facebook', 'facebook.com', 'l.facebook.com', 'm.facebook.com', 'lm.facebook.com'],
        'Google' => ['google'],
        'Yandex' => ['yandex', 'ya.ru'],
        'Bing' => ['bing', 'bing.com'],
        'GitHub' => ['gh', 'github', 'github.com'],
        'LinkedIn' => ['li', 'linkedin', 'linkedin.com', 'lnkd.in'],
        'YouTube' => ['yt', 'youtube', 'youtube.com', 'm.youtube.com', 'youtu.be'],
        'X (Twitter)' => ['x', 'twitter', 'x.com', 't.co', 'twitter.com'],
        'TikTok' => ['tiktok', 'tiktok.com'],
        'WhatsApp' => ['wa', 'whatsapp', 'whatsapp.com', 'l.wl.co'],
        'algor.uz' => ['algor', 'algor.uz'],
        'Rezyume' => ['cv', 'resume', 'rezyume'],
        'Bot' => ['bot', 'word_pdf7_bot'],
    ];

    private const BOTS = '/bot|crawl|spider|slurp|preview|facebookexternalhit|telegrambot|whatsapp\/|curl|wget|python|httpclient|headless|lighthouse|monitor|uptime|scan|go-http|axios|node-fetch|java\/|okhttp|php\//i';

    public static function shouldTrack(Request $request, $response): bool
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }
        if ($request->is('admin', 'admin/*', 'lang/*', 'up', 'sitemap.xml', 'blog/feed.xml', 'build/*', 'storage/*')) {
            return false;
        }
        if (auth()->check() || preg_match(self::BOTS, (string) $request->userAgent()) || ! $request->userAgent()) {
            return false;
        }
        if ($request->is('resume.pdf')) {
            return true;
        }

        return str_contains((string) $response->headers->get('Content-Type'), 'text/html');
    }

    public static function record(Request $request): void
    {
        try {
            $ua = (string) $request->userAgent();
            $ip = (string) $request->ip();
            $session = $request->hasSession() ? $request->session() : null;

            [$source, $referrer, $campaign] = self::source($request, $ua);
            // Sessiya davomida birinchi manbani saqlab qolamiz (ichki sahifalarga o'tganda "o'z sayti" chiqmasligi uchun)
            if ($source === null) {
                $source = $session?->get('visit_src') ?? self::DIRECT;
                $campaign = $session?->get('visit_cmp');
            } else {
                $session?->put(['visit_src' => $source, 'visit_cmp' => $campaign]);
            }

            [$cc, $country, $city] = self::geo($ip);

            Visit::create([
                'visitor' => substr(hash('sha256', $ip.'|'.$ua.'|'.now()->toDateString().'|'.config('app.key')), 0, 16),
                'path' => mb_substr('/'.ltrim($request->path(), '/'), 0, 255),
                'source' => mb_substr($source, 0, 60),
                'referrer' => $referrer ? mb_substr($referrer, 0, 255) : null,
                'campaign' => $campaign ? mb_substr($campaign, 0, 100) : null,
                'country_code' => $cc,
                'country' => $country,
                'city' => $city,
                'device' => self::device($ua),
                'browser' => self::browser($ua),
                'os' => self::os($ua),
                'lang' => app()->getLocale(),
            ]);

            if (random_int(1, 500) === 1) {
                Visit::where('created_at', '<', now()->subYear())->delete();
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** @return array{0: ?string, 1: ?string, 2: ?string} [manba yoki null (ichki o'tish), referrer domeni, kampaniya] */
    private static function source(Request $request, string $ua): array
    {
        $tag = strtolower(trim((string) ($request->query('utm_source') ?? $request->query('ref') ?? '')));
        $campaign = $request->query('utm_campaign') ?: $request->query('utm_medium');
        $campaign = is_string($campaign) ? $campaign : null;

        $refHost = null;
        if ($ref = $request->headers->get('referer')) {
            $refHost = strtolower(preg_replace('/^www\./', '', (string) parse_url($ref, PHP_URL_HOST)));
            if ($refHost === strtolower(preg_replace('/^www\./', '', $request->getHost()))) {
                $refHost = null; // o'z saytimiz ichida o'tish
                if ($tag === '') {
                    return [null, null, null];
                }
            }
        }

        if ($tag !== '') {
            return [self::label($tag) ?? ucfirst($tag), $refHost, $campaign];
        }
        if ($refHost) {
            return [self::label($refHost) ?? $refHost, $refHost, $campaign];
        }
        if (str_contains($ref ?? '', 'android-app://org.telegram')) {
            return ['Telegram', null, null];
        }
        // Ilova ichidagi brauzerlar referrer yubormaydi — UA bo'yicha aniqlaymiz
        foreach (['Instagram' => 'Instagram', 'FBAN|FBAV|FB_IAB' => 'Facebook', 'Telegram' => 'Telegram', 'TikTok|musical_ly|BytedanceWebview' => 'TikTok', 'LinkedInApp' => 'LinkedIn'] as $re => $name) {
            if (preg_match("/$re/i", $ua)) {
                return [$name, null, $campaign];
            }
        }

        return [$request->hasSession() && $request->session()->has('visit_src') ? null : self::DIRECT, null, null];
    }

    private static function label(string $v): ?string
    {
        foreach (self::SOURCES as $name => $keys) {
            if (in_array($v, $keys, true)) {
                return $name;
            }
        }
        foreach (['google' => 'Google', 'yandex' => 'Yandex', 'bing' => 'Bing', 'duckduckgo' => 'DuckDuckGo', 'mail.ru' => 'Mail.ru'] as $needle => $name) {
            if (str_contains($v, $needle)) {
                return $name;
            }
        }

        return null;
    }

    /** @return array{0: ?string, 1: ?string, 2: ?string} */
    private static function geo(string $ip): array
    {
        static $reader = false;
        try {
            if ($reader === false) {
                $file = storage_path('app/geoip/city.mmdb');
                $reader = is_file($file) ? new Reader($file) : null;
            }
            $r = $reader?->get($ip);
            if (! $r) {
                return [null, null, null];
            }

            return [$r['country']['iso_code'] ?? null, $r['country']['names']['en'] ?? null, $r['city']['names']['en'] ?? null];
        } catch (Throwable) {
            return [null, null, null];
        }
    }

    private static function device(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/iPad|Tablet|SM-T|Tab(?!le)/i', $ua) => 'tablet',
            (bool) preg_match('/Mobi|Android|iPhone|iPod/i', $ua) => 'mobile',
            default => 'desktop',
        };
    }

    private static function browser(string $ua): string
    {
        foreach ([
            'Instagram' => 'Instagram', 'FBAN|FBAV' => 'Facebook', 'Telegram' => 'Telegram', 'YaBrowser' => 'Yandex',
            'SamsungBrowser' => 'Samsung', 'OPR\/|Opera' => 'Opera', 'Edg\/' => 'Edge', 'Firefox|FxiOS' => 'Firefox',
            'CriOS|Chrome' => 'Chrome', 'Safari' => 'Safari',
        ] as $re => $name) {
            if (preg_match("/$re/", $ua)) {
                return $name;
            }
        }

        return 'Boshqa';
    }

    private static function os(string $ua): string
    {
        foreach (['Android' => 'Android', 'iPhone|iPad|iPod' => 'iOS', 'Windows' => 'Windows', 'Mac OS X|Macintosh' => 'macOS', 'CrOS' => 'ChromeOS', 'Linux' => 'Linux'] as $re => $name) {
            if (preg_match("/$re/", $ua)) {
                return $name;
            }
        }

        return 'Boshqa';
    }
}
