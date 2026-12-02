<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pemakaian:
     * - RoleMiddleware::class . ':admin,pengurus'
     * - 'role:admin,pengurus' (jika sudah didaftarkan alias-nya di bootstrap/app.php)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Anda harus login untuk mengakses halaman ini.');
        }

        // Cek status aktif akun jika kolom is_active tersedia di model User
        if (isset($user->is_active) && !$user->is_active) {
            abort(403, 'Akun Anda sedang tidak aktif.');
        }

        $allowedRoles = array_map(static fn (string $role): string => strtolower(trim($role)), $roles);
        $userRole = strtolower(trim((string) $user->role));

        abort_unless(
            in_array($userRole, $allowedRoles, true),
            403,
            'Anda tidak memiliki hak akses untuk halaman ini.'
        );

        return $next($request);
    }
}