<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleEtagCaching
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if (! $response->isSuccessful() || ! str_contains((string) $response->headers->get('Content-Type'), 'application/json')) {
            return $response;
        }

        $etag = 'W/"'.sha1((string) $response->getContent()).'"';
        $response->headers->set('ETag', $etag);

        if ($request->headers->get('If-None-Match') === $etag) {
            $response->setStatusCode(304);
            $response->setContent(null);
        }

        return $response;
    }
}
