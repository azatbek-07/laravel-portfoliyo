<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public const PERIODS = [1 => 'Bugun', 7 => '7 kun', 30 => '30 kun', 90 => '90 kun', 365 => '1 yil'];

    public function __invoke(Request $request)
    {
        $days = (int) $request->query('days', 7);
        $days = array_key_exists($days, self::PERIODS) ? $days : 7;
        $from = now()->subDays($days - 1)->startOfDay();
        $base = fn () => Visit::where('created_at', '>=', $from);

        $group = fn (string $col, int $limit = 10) => $base()
            ->selectRaw("COALESCE($col, 'Noma’lum') AS name, COUNT(*) AS views, COUNT(DISTINCT visitor) AS visitors")
            ->groupBy('name')->orderByDesc('visitors')->orderByDesc('views')->limit($limit)->get();

        $daily = $base()
            ->selectRaw('DATE(created_at) AS d, COUNT(*) AS views, COUNT(DISTINCT visitor) AS visitors')
            ->groupBy('d')->orderBy('d')->get()->keyBy('d');
        $series = collect(range($days - 1, 0))->map(function ($i) use ($daily) {
            $d = now()->subDays($i)->toDateString();

            return ['date' => $d, 'views' => (int) ($daily[$d]->views ?? 0), 'visitors' => (int) ($daily[$d]->visitors ?? 0)];
        });

        return view('admin.analytics', [
            'days' => $days,
            'periods' => self::PERIODS,
            'totals' => [
                'views' => $base()->count(),
                'visitors' => $base()->distinct()->count('visitor'),
                'today' => Visit::where('created_at', '>=', today())->distinct()->count('visitor'),
                'countries' => $base()->whereNotNull('country_code')->distinct()->count('country_code'),
            ],
            'sources' => $group('source', 15),
            'countries' => $base()
                ->selectRaw('country_code, COALESCE(country, \'Noma’lum\') AS name, COUNT(*) AS views, COUNT(DISTINCT visitor) AS visitors')
                ->groupBy('country_code', 'name')->orderByDesc('visitors')->limit(10)->get(),
            'cities' => $base()->whereNotNull('city')
                ->selectRaw('country_code, city AS name, COUNT(*) AS views, COUNT(DISTINCT visitor) AS visitors')
                ->groupBy('country_code', 'city')->orderByDesc('visitors')->limit(10)->get(),
            'pages' => $group('path', 10),
            'devices' => $group('device', 5),
            'browsers' => $group('browser', 8),
            'oses' => $group('os', 8),
            'series' => $series,
            'latest' => Visit::latest('id')->take(40)->get(),
            'links' => [
                'Telegram kanal (@coderazat)' => 'telegram',
                'Instagram bio' => 'instagram',
                'GitHub profil' => 'github',
                'LinkedIn' => 'linkedin',
                'Rezyume (CV)' => 'cv',
                'Rasm converter bot' => 'bot',
                'algor.uz' => 'algor',
            ],
        ]);
    }
}
