<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            // Pengguna biasa tidak perlu melihat 403 mentah: arahkan ke ringkasan.
            if ($user) {
                return redirect()
                    ->route('admin.overview')
                    ->with('error', 'Halaman tersebut khusus administrator. Berikut ringkasan yang dapat Anda akses.');
            }

            abort(403, 'Halaman ini hanya dapat diakses administrator.');
        }

        return $next($request);
    }
}
