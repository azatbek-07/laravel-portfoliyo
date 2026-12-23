<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale', 'uz');

        if (!in_array($locale, ['uz', 'kaa', 'ru', 'en'], true)) {
            $locale = 'uz';
        }

        App::setLocale($locale);
        // Carbon'da 'uz' kirillcha; sanalar lotincha chiqishi uchun uz_Latn ishlatamiz
        \Carbon\Carbon::setLocale($locale === 'uz' ? 'uz_Latn' : $locale);

        return $next($request);
    }
}
