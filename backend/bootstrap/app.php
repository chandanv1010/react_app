<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Response;
use Illuminate\Database\QueryException;
use App\Http\Middleware\JwtMiddleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Exceptions\SecurityException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jwt' => JwtMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // $exceptions->shouldRenderJsonWhen(
        //     fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        // );

        $exceptions->render(function(Throwable $e){
            return ApiResource::message(false, $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        });

        $exceptions->render(function(SecurityException $e){
            return ApiResource::message(false, $e->getMessage(), Response::HTTP_BAD_REQUEST);
        });

        $exceptions->render(function(NotFoundHttpException $e){
            return ApiResource::message(false, $e->getMessage(), Response::HTTP_NOT_FOUND);
        });

        $exceptions->render(function(AuthenticationException $e){
            return ApiResource::message(false, $e->getMessage(), Response::HTTP_UNAUTHORIZED);
        });


    })->create();
