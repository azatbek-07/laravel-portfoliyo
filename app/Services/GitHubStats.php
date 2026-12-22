<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Public GitHub profile numbers for the home page, cached so the site never
 * waits on (or hits the rate limit of) the GitHub API.
 */
class GitHubStats
{
    public const USERNAME = 'azatbek-07';

    public function get(): ?array
    {
        $cached = Cache::get('github_stats');
        if ($cached !== null) {
            return $cached ?: null;
        }

        $stats = $this->fetch();
        // On failure remember an empty result briefly so a GitHub outage doesn't slow every request
        Cache::put('github_stats', $stats ?? [], $stats ? now()->addHours(6) : now()->addMinutes(15));

        return $stats;
    }

    protected function fetch(): ?array
    {
        try {
            $http = Http::timeout(5)->acceptJson()->withHeaders(['User-Agent' => 'portfolio-site']);
            $user = $http->get('https://api.github.com/users/' . self::USERNAME)->throw()->json();
            $repos = collect($http->get('https://api.github.com/users/' . self::USERNAME . '/repos', [
                'per_page' => 100,
                'sort' => 'pushed',
            ])->throw()->json())->reject(fn ($r) => $r['fork'] || $r['name'] === self::USERNAME);

            $languages = $repos->pluck('language')->filter()->countBy()->sortDesc();
            $total = max(1, $languages->sum());

            return [
                'url' => $user['html_url'],
                'repos' => (int) $user['public_repos'],
                'followers' => (int) $user['followers'],
                'stars' => (int) $repos->sum('stargazers_count'),
                'since' => substr($user['created_at'], 0, 4),
                'languages' => $languages->take(5)->map(fn ($n, $name) => [
                    'name' => $name,
                    'percent' => round($n / $total * 100),
                ])->values()->all(),
                'recent' => $repos->sortByDesc('pushed_at')->take(4)->map(fn ($r) => [
                    'name' => $r['name'],
                    'url' => $r['html_url'],
                    'description' => $r['description'],
                    'language' => $r['language'],
                    'stars' => $r['stargazers_count'],
                    'pushed_at' => $r['pushed_at'],
                ])->values()->all(),
            ];
        } catch (Throwable $e) {
            Log::warning('GitHub stats fetch failed: ' . $e->getMessage());
            return null;
        }
    }
}
