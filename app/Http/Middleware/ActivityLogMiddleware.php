<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log if user is a guest OR is authenticated and NOT 'owner'
        if (!Auth::check() || Auth::user()->role !== 'owner') {
            // Filter out common static assets or specific routes if needed
            if (!$request->expectsJson() && $request->isMethod('GET')) {
                $this->logActivity($request, 'Mengakses Halaman');
            } elseif ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH') || $request->isMethod('DELETE')) {
                $this->logActivity($request, 'Melakukan Aksi Form');
            }
        }

        return $response;
    }

    protected function logActivity(Request $request, $activityType)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity' => $activityType . ': ' . ($request->route() ? $request->route()->getName() : $request->path()),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);
    }
}
