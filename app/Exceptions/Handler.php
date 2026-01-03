<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register any exception handling callbacks for the application.
     */
    public function register(): void
    {
        //
    }

    public function render(Request $request, Throwable $exception)
    {
        if ($request->wantsJson() || $request->is('api/*')) {
            $status = $this->isHttpException($exception)
                ? $exception->getStatusCode()
                : Response::HTTP_INTERNAL_SERVER_ERROR;

            $message = $this->friendlyMessage($exception, $status);

            return ApiResponse::error($message, $status);
        }

        return parent::render($request, $exception);
    }

    public function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return ApiResponse::error('Unauthenticated.', Response::HTTP_UNAUTHORIZED);
        }

        return parent::unauthenticated($request, $exception);
    }

    protected function friendlyMessage(Throwable $exception, int $status): string
    {
        if ($exception instanceof AuthorizationException) {
            return 'This action is unauthorized.';
        }

        if (config('app.debug')) {
            return $exception->getMessage() ?: Response::$statusTexts[$status] ?? 'Unexpected error';
        }

        return Response::$statusTexts[$status] ?? 'Unexpected error';
    }
}
