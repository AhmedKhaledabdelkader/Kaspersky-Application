<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthenticationMiddleware;
use App\Http\Middleware\PermissionMiddleware;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\ValidateLoginUser;
use App\Http\Middleware\ValidateReseller;
use App\Http\Middleware\ValidateUpdateReseller;
use App\Http\Middleware\ValidateUser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use League\Config\Exception\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
 
            'validate.reseller' => ValidateReseller::class,
            'validate.update.reseller' => ValidateUpdateReseller::class,
            'validate.user' => ValidateUser::class,
           'auth.token'  => AuthenticationMiddleware::class,  
            'admin'       => AdminMiddleware::class,           
            'role'        => RoleMiddleware::class,             
            'permission'  => PermissionMiddleware::class,
            'validate.login.user' =>ValidateLoginUser::class,

            
              
        ]);




    })
    ->withExceptions(function (Exceptions $exceptions) {
        
 $exceptions->render(function (NotFoundHttpException $e, $request) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Route not found'
            ], 404);
        });

        $exceptions->render(function (ValidationException $e, $request) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 422);
        });
     
        $exceptions->render(function (Throwable $e, $request) {
    return response()->json([
        'status'  => 'error',
        'message' => $e->getMessage(),
        'file'    => $e->getFile(),
        'line'    => $e->getLine(),
        'trace'   => $e->getTrace(), // optional, full stack trace
    ], 500);
});






    })->create();
