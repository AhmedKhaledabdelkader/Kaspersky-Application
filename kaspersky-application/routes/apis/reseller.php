<?php

use App\Http\Controllers\apis\ResellerController;
use Illuminate\Support\Facades\Route;


Route::post('/', [ResellerController::class, 'store'])->middleware(["validate.reseller"]);

Route::get('/', [ResellerController::class, 'index']);

Route::post('/{id}', [ResellerController::class, 'update'])->middleware(["validate.update.reseller"]);

Route::delete('/{id}', [ResellerController::class, 'destroy']);



