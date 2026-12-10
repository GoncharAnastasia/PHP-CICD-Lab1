<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProductAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') &&
            $request->header('X-App-Client') !== 'NovaShop-Admin') {
            return response()->json([
                'status' => 'access_denied',
                'message' => 'Недостатньо прав для додавання товару',
            ], 403);
        }

        $response = $next($request);
        $response->headers->set('X-Security-Policy', 'Enforced');

        return $response;
    }
}
