<?php

namespace App\Http\Middleware\Admin;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Author
{
    // Check Admin permissions
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // Get authenticated Admin
        $admin = $request->user('admin');

        // Check authentication
        if (!$admin) {
            return response()->json([
                'message' => 'Unauthenticated Admin',
            ], 401);
        }

        // Check permission
        if (! $admin->hasPermissions($permission)) {
            return response()->json([
                'message' => 'Admin has no permission',
            ], 403);
        }

        return $next($request);
    }
}