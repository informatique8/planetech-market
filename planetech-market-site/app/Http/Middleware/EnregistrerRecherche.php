<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnregistrerRecherche
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    $terme = mb_substr(mb_strtolower(trim((string) $request->query('q'))), 0, 60);

    if ($terme !== '') {
        \Illuminate\Support\Facades\DB::table('recherches')->insertOrIgnore(['terme' => $terme]);
        \Illuminate\Support\Facades\DB::table('recherches')->where('terme', $terme)->increment('total');
    }

    return $next($request);
}
}
