<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

// Auth
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me',      [AuthController::class, 'me']);
    });
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Contests (admin only for write operations)
    Route::get('contests',               [ContestController::class, 'index']);
    Route::get('contests/{contest}',     [ContestController::class, 'show']);
    Route::middleware('role:admin')->group(function () {
        Route::post('contests',              [ContestController::class, 'store']);
        Route::put('contests/{contest}',     [ContestController::class, 'update']);
        Route::delete('contests/{contest}',  [ContestController::class, 'destroy']);
    });

    // Submissions
    Route::get('contests/{contest}/submissions',  [SubmissionController::class, 'index']);
    Route::post('contests/{contest}/submissions', [SubmissionController::class, 'store']);
    Route::get('submissions/{submission}',        [SubmissionController::class, 'show']);
    Route::put('submissions/{submission}',        [SubmissionController::class, 'update']);
    Route::post('submissions/{submission}/submit', [SubmissionController::class, 'submit']);
    Route::post('submissions/{submission}/status', [SubmissionController::class, 'changeStatus']);

    // Comments
    Route::get('submissions/{submission}/comments',  [CommentController::class, 'index']);
    Route::post('submissions/{submission}/comments', [CommentController::class, 'store']);

    // Attachments
    Route::post('submissions/{submission}/attachments', [AttachmentController::class, 'store']);
    Route::delete('attachments/{attachment}',           [AttachmentController::class, 'destroy']);
    Route::get('attachments/{attachment}/download',     [AttachmentController::class, 'download']);
});
