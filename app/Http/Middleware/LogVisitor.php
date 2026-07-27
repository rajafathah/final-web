<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\VisitorLog;
use Illuminate\Support\Facades\Auth;

class LogVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Exclude admin routes, API endpoints, development routes, and logging out
        if ($request->is('admin*') || $request->is('api*') || $request->is('up') || $request->is('_debugbar*') || $request->is('logout')) {
            return $next($request);
        }

        try {
            VisitorLog::create([
                'user_id' => Auth::id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
                'path' => $request->path(),
                'method' => $request->method(),
            ]);
        } catch (\Exception $e) {
            // Silently log error to avoid interrupting the user's experience
            logger()->error('Failed to log visitor: ' . $e->getMessage());
        }

        return $next($request);
    }
}
