<?php

use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\ContestWebController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\SubmissionWebController;
use Illuminate\Support\Facades\Route;

// Нужен для auth middleware — возвращает JSON/редирект на логин
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login']);
Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

// Корень → логин или дашборд
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Защищённые web-маршруты
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Конкурсы
    Route::get('/contests', [ContestWebController::class, 'index'])->name('contests.index');
    Route::post('/contests', [ContestWebController::class, 'store'])->name('contests.store');
    Route::get('/contests/{contest}', [ContestWebController::class, 'show'])->name('contests.show');
    Route::put('/contests/{contest}', [ContestWebController::class, 'update'])->name('contests.update');
    Route::delete('/contests/{contest}', [ContestWebController::class, 'destroy'])->name('contests.destroy');

    // Заявки
    Route::get('/contests/{contest}/submissions/create', [SubmissionWebController::class, 'create'])
        ->name('contests.submissions.create');
    Route::post('/contests/{contest}/submissions', [SubmissionWebController::class, 'store'])
        ->name('contests.submissions.store');

    Route::get('/submissions/{submission}', [SubmissionWebController::class, 'show'])
        ->name('submissions.show');
    Route::put('/submissions/{submission}', [SubmissionWebController::class, 'update'])
        ->name('submissions.update');
    Route::post('/submissions/{submission}/submit', [SubmissionWebController::class, 'submit'])
        ->name('submissions.submit');
    Route::post('/submissions/{submission}/status', [SubmissionWebController::class, 'changeStatus'])
        ->name('submissions.changeStatus');

    // Комментарии
    Route::post('/submissions/{submission}/comments', [SubmissionWebController::class, 'addComment'])
        ->name('submissions.comments');

    // Файлы
    Route::post('/submissions/{submission}/attachments', [SubmissionWebController::class, 'uploadAttachment'])
        ->name('submissions.attachments.upload');
    Route::delete('/submissions/{submission}/attachments/{attachment}', [SubmissionWebController::class, 'deleteAttachment'])
        ->name('submissions.attachments.delete');
});
