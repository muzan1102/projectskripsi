<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika user belum login, atau role user tidak sama dengan yang diminta
        if (!$request->user() || $request->user()->role !== $role) {
            
            // Jika dia admin tapi nyasar ke route karyawan (atau sebaliknya), tendang ke dashboard masing-masing
            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}