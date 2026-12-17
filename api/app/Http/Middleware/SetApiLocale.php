<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;


class SetApiLocale
{
public function handle(Request $request, Closure $next)
{
$supported = array_keys(config('laravellocalization.supportedLocales'));

        $locale = $this->resolveLocale($request, $supported);

        if ($locale !== null) {
            App::setLocale($locale);
        }

        return $next($request);
    }

    private function resolveLocale(Request $request, array $supported): ?string
    {

        if ($request->filled('locale')) {
            $candidate = strtolower($request->input('locale'));
            if (in_array($candidate, $supported, true)) {
                return $candidate;
            }
        }

        $fromHeader = $this->fromAcceptLanguage($request, $supported);
        if ($fromHeader !== null) {
            return $fromHeader;
        }

        $default = config('app.locale');
        return in_array($default, $supported, true) ? $default : null;
    }

    private function fromAcceptLanguage(Request $request, array $supported): ?string
    {
        $header = $request->header('Accept-Language', '');
        if ($header === '') {
            return null;
        }

        foreach (explode(',', $header) as $part) {
            $tag = strtolower(trim(explode(';', $part)[0]));
            if ($tag === '') {
                continue;
            }
            $primary = substr($tag, 0, 2); // ru-RU -> ru, en-US -> en
            if (in_array($primary, $supported, true)) {
                return $primary;
            }
        }

        return null;
    }
}
