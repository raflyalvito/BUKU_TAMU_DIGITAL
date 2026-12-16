<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAreaOperasional
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isPetugasAreaOperasional()) {
            abort(403, 'Fitur pemindaian dan verifikasi hanya dapat diakses oleh Petugas Pos Area Operasional.');
        }

        return $next($request);
    }
}
