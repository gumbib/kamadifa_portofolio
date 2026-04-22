<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Localization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('admin*') || $request->is('dashboard*') || $request->is('profile*')) {
            $locale = session()->get('admin_locale', config('app.locale'));
        } else {
            $locale = session()->get('web_locale', config('app.locale'));
        }
        
        // Ensure locale is either 'id' or 'en'
        if (!in_array($locale, ['en', 'id'])) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
