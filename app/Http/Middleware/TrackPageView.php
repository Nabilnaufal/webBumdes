<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {

        if (
            $request->isMethod('GET') &&
            $response->getStatusCode() === 200 &&
            ! $request->is('admin/*') &&
            ! $request->is('_ignition/*') &&
            ! str_contains($request->path(), '.')
        ) {
            PageView::create([
                'ip' => $request->ip(),
                'url' => $request->path(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 255),
                'visited_at' => now(),
            ]);
        }
    }
}
