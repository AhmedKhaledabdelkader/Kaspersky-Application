<?php


use Illuminate\Support\Facades\Route;



Route::prefix('users')->group(base_path('routes/apis/user.php'));

Route::prefix('resellers')->group(base_path('routes/apis/reseller.php'));