<?php

use Illuminate\Support\Facades\Route;
use Modules\Category\Http\Controllers\CategoryController;

// حذف middleware احراز هویت
Route::prefix('v1')->group(function () {
    Route::apiResource('categories', CategoryController::class);
});