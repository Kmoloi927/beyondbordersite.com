<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class XSSProtect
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
                $value = strip_tags(
                    str_replace(['&lt;', '&gt;'], '', $value),
                    '<span><p><a><b><i><u><strong><br><hr><table><tr><th><td><ul><ol><li><h1><h2><h3><h4><h5><h6><del><ins><sup><sub><pre><address><img><figure><embed><iframe><video><style>'
                );
            }
        });

        $request->merge($input);

        return $next($request);
    }
}
