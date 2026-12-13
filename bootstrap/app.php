<?php
use App\Support\ApiResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use App\Http\Middleware\EnsureRole;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias(['role'=>EnsureRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*') || $request->expectsJson());
        $exceptions->render(function (ValidationException $e, Request $request) { if (!$request->is('api/*')) { return null; } return ApiResponse::error('Validation failed',422,$e->errors()); });
        $exceptions->render(function (AuthenticationException $e, Request $request) { if (!$request->is('api/*')) { return null; } return ApiResponse::error('Unauthenticated',401); });
        $exceptions->render(function (AuthorizationException $e, Request $request) { if (!$request->is('api/*')) { return null; } return ApiResponse::error('Forbidden',403); });
        $exceptions->render(function (ModelNotFoundException $e, Request $request) { if (!$request->is('api/*')) { return null; } return ApiResponse::error('Resource not found',404); });
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) { if (!$request->is('api/*')) { return null; } return ApiResponse::error($e->getMessage() ?: 'Request failed',$e->getStatusCode()); });
    })->create();
