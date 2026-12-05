<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetApplicationLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = 'en';

        if (!Auth::check() || Auth::user()->role === 'farmer') {
            $selectedLocale = $request->session()->get('locale', 'en');

            if (in_array($selectedLocale, ['en', 'fil'], true)) {
                $locale = $selectedLocale;
            }
        }

        App::setLocale($locale);

        return $next($request);
    }
}
