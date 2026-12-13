<?php

namespace App\Http\Middleware;
use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
    */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('x-api-key');

        if (! $key) {
            abort(401);
        }

        $apiKey = ApiKey::where('key', hash('sha256', $key))->first();

        if (! $apiKey) {
            abort(401);
        }

        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
