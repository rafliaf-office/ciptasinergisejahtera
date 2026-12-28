<?php

namespace App\Http\Middleware;

use App\Services\ActivityNotificationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordActivityNotification
{
    public function handle(Request $request, Closure $next): Response
    {
        $method = strtoupper($request->method());
        if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $next($request);
        }

        ActivityNotificationService::startTracking();
        try {
            $response = $next($request);
            ActivityNotificationService::recordFromRequest($request, $response);
            return $response;
        } finally {
            ActivityNotificationService::stopTracking();
        }
    }
}
