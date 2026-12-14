<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HtmlSpecialchars
{
    private const EXCLUDED_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        '_token',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $input = array_filter($request->all(), fn ($v) => $v !== null && $v !== '');

        array_walk_recursive($input, function (&$value, $key) {
            if (is_string($value) && !in_array($key, self::EXCLUDED_KEYS, true)) {
                $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        });

        $request->merge($input);

        return $next($request);
    }
}
