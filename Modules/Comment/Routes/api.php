<?php

use Illuminate\Support\Facades\Route;
use Modules\Comment\Http\Controllers\CategoryController;

// حذف middleware احراز هویت
Route::prefix('v1')->group(function () {
    Route::apiResource('comments', CommentController::class);
});