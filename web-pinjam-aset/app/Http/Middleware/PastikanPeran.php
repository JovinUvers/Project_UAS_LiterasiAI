<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi halaman per peran. Contoh di rute: ->middleware('peran:admin')
 */
class PastikanPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        if (! $request->user() || ! in_array($request->user()->peran, $peran, true)) {
            abort(403, 'Halaman ini tidak tersedia untuk peranmu.');
        }

        return $next($request);
    }
}
