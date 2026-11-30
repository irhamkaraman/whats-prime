<?php

namespace App\Support;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ApiExceptionRenderer
{
    public static function render(Throwable $exception, Request $request): ?Response
    {
        $isPlainJsonRequest = $request->expectsJson() && ! $request->header('X-Inertia');

        if (! $request->is('api/*') && ! $isPlainJsonRequest) {
            return null;
        }

        if ($exception instanceof ValidationException) {
            return self::applySecurityHeaders(response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $exception->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY));
        }

        if ($exception instanceof AuthenticationException) {
            return self::applySecurityHeaders(response()->json([
                'message' => 'Unauthorized.',
            ], Response::HTTP_UNAUTHORIZED));
        }

        if ($exception instanceof AuthorizationException) {
            return self::applySecurityHeaders(response()->json([
                'message' => 'Forbidden.',
            ], Response::HTTP_FORBIDDEN));
        }

        if ($exception instanceof HttpExceptionInterface) {
            $status = $exception->getStatusCode();
            $message = self::httpMessageForStatus($status);
            $headers = $status === Response::HTTP_TOO_MANY_REQUESTS
                ? $exception->getHeaders()
                : [];

            return self::applySecurityHeaders(response()->json([
                'message' => $message,
            ], $status, $headers));
        }

        return self::applySecurityHeaders(response()->json([
            'message' => 'An unexpected server error occurred.',
        ], Response::HTTP_INTERNAL_SERVER_ERROR));
    }

    public static function applySecurityHeaders(Response $response): Response
    {
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->remove('X-Powered-By');

        return $response;
    }

    private static function httpMessageForStatus(int $status): string
    {
        return match ($status) {
            Response::HTTP_UNAUTHORIZED => 'Unauthorized.',
            Response::HTTP_FORBIDDEN => 'Forbidden.',
            Response::HTTP_NOT_FOUND => 'Endpoint or resource not found.',
            Response::HTTP_METHOD_NOT_ALLOWED => 'Method not allowed for this endpoint.',
            Response::HTTP_TOO_MANY_REQUESTS => 'Too many requests. Please slow down.',
            default => $status >= 500
                ? 'An unexpected server error occurred.'
                : 'Request could not be processed.',
        };
    }
}
