<?php

use App\Http\Controllers\apis\UserController;
use Illuminate\Support\Facades\Route;


//'permission:create-users'

Route::middleware(['auth.token'])->group(function () {



    
    Route::middleware(['admin'])->group(function () {

      /*  Route::get('/users', [UserController::class, 'index'])
             ->middleware('permission:view-users')
             ->name('users.index');

        Route::get('/users/{user}', [UserController::class, 'show'])
             ->middleware('permission:view-users')
             ->name('users.show');*/

             

Route::post('/', [UserController::class, 'store'])
->middleware(['validate.user']);

        

        
    });

    // ── Super Admin only ──────────────────────────────────────────────
   /* Route::middleware(['role:super_admin'])->group(function () {

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
             ->middleware('permission:delete-users')
             ->name('users.destroy');
    });*/
});

Route::post('/signin', [UserController::class, 'login'])->middleware(['validate.login.user']);

Route::get('/email/verify/{id}/{hash}', [UserController::class, 'verify'])
    ->middleware('signed')
    ->name('verification.verify');