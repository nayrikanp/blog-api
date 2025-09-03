<?php

use Illuminate\Support\Facades\Route;
use Modules\Post\Http\Controllers\PostController;

// حذف middleware احراز هویت
Route::prefix('v1')->group(function () {
    Route::apiResource('posts', PostController::class);
});