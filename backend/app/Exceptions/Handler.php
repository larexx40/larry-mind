<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Support\Str;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        //
    ];

    protected $dontFlash = [
        //
    ];

    public function register(): void
    {
        $this->reportable(function (\Throwable $e) {
            if (app()->bound('sentry') && $this->shouldReport($e)) {
                app('sentry')->captureException($e);
            }
        });
    }

    public function render($request, \Throwable $exception): JsonResponse
    {
        if ($exception instanceof ValidationException) {
            return $this->validationException($exception);
        }

        if ($exception instanceof AuthenticationException) {
            return $this->authenticationException($exception);
        }

        if ($exception instanceof AuthorizationException) {
            return $this->authorizationException($exception);
        }

        if ($exception instanceof ModelNotFoundException) {
            return $this->modelNotFoundException($exception);
        }

        if ($exception instanceof NotFoundHttpException) {
            return $this->notFoundHttpException($exception);
        }

        if ($exception instanceof AccessDeniedHttpException) {
            return $this->accessDeniedHttpException($exception);
        }

        return $this->genericException($exception);
    }

    protected function validationException(ValidationException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'VALIDATION_ERROR',
                'message' => 'The given data was invalid.',
                'details' => $exception->errors(),
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], 422);
    }

    protected function authenticationException(AuthenticationException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'UNAUTHENTICATED',
                'message' => 'Unauthenticated. Please provide valid authentication credentials.',
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], 401);
    }

    protected function authorizationException(AuthorizationException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'FORBIDDEN',
                'message' => 'This action is unauthorized.',
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], 403);
    }

    protected function modelNotFoundException(ModelNotFoundException $exception): JsonResponse
    {
        $modelName = class_basename($exception->getModel());

        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'NOT_FOUND',
                'message' => "{$modelName} not found.",
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], 404);
    }

    protected function notFoundHttpException(NotFoundHttpException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'NOT_FOUND',
                'message' => 'The requested resource was not found.',
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], 404);
    }

    protected function accessDeniedHttpException(AccessDeniedHttpException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'FORBIDDEN',
                'message' => 'Access denied.',
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], 403);
    }

    protected function genericException(\Throwable $exception): JsonResponse
    {
        $statusCode = 500;

        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
            $statusCode = $exception->getStatusCode();
        } elseif (method_exists($exception, 'getCode') && $exception->getCode() > 0) {
            $statusCode = $exception->getCode();
        }

        if (app()->environment('production')) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INTERNAL_SERVER_ERROR',
                    'message' => 'An internal server error occurred.',
                ],
                'meta' => [
                    'timestamp' => now()->toISOString(),
                    'request_id' => Str::uuid()->toString(),
                ]
            ], $statusCode);
        }

        return response()->json([
            'success' => false,
            'error' => [
                'code' => 'INTERNAL_SERVER_ERROR',
                'message' => $exception->getMessage(),
                'details' => [
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => collect($exception->getTrace())->map(function ($trace) {
                        return array_intersect_key($trace, ['file', 'line', 'function', 'class', 'type']);
                    })->all(),
                ],
            ],
            'meta' => [
                'timestamp' => now()->toISOString(),
                'request_id' => Str::uuid()->toString(),
            ]
        ], $statusCode);
    }
}
