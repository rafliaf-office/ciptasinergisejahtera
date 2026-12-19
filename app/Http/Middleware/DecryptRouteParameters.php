<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\IdEncryptionHelper;

class DecryptRouteParameters
{
    /**
     * Handle an incoming request.
     * Automatically decodes any encrypted UUID parameters in the route to their original integer IDs.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route();
        if ($route) {
            $parameters = $route->parameters();
            foreach ($parameters as $key => $value) {
                if (is_string($value) && IdEncryptionHelper::isEncrypted($value)) {
                    $decrypted = IdEncryptionHelper::decrypt($value);
                    if ($decrypted !== null && $decrypted !== $value) {
                        $route->setParameter($key, (string)$decrypted);
                        $request->attributes->set('encrypted_' . $key, $value);
                    }
                }
            }
        }

        return $next($request);
    }
}

