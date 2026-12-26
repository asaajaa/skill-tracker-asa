<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LearningLogController;
use App\Http\Controllers\SkillController;
use App\Http\Middleware\DemoAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return session('demo_logged_in')
        ? redirect()->route('skills.index')
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(DemoAuth::class)->group(function () {
    Route::resource('skills', SkillController::class);

    Route::post('skills/{skill}/logs', [LearningLogController::class, 'store'])->name('skills.logs.store');
    Route::put('logs/{learningLog}', [LearningLogController::class, 'update'])->name('logs.update');
    Route::delete('logs/{learningLog}', [LearningLogController::class, 'destroy'])->name('logs.destroy');
});
