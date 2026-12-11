<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectController;
use App\Models\Project;

Route::get('/', function () {
    $projects = Project::latest()->take(6)->get();
    return view('welcome', compact('projects'));
})->name('home');

Route::middleware('guest.admin')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('admin')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/projects/report/pdf', [ProjectController::class, 'report'])->name('projects.report');
    Route::resource('projects', ProjectController::class)->except(['show']);
});
