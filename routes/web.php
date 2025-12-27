<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\ResponseController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    $responses = \App\Models\Response::with('assessment')
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    $assessments = \App\Models\Assessment::latest()->take(6)->get();

    return Inertia::render('Dashboard', [
        'responses' => $responses,
        'assessments' => $assessments
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Public Assessment Routes (View & Take)
    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/{assessment}', [AssessmentController::class, 'show'])->name('assessments.show');
    
    // Admin Only Assessment Routes (Manage)
    Route::middleware(['admin'])->group(function () {
        Route::get('/assessments/create', [AssessmentController::class, 'create'])->name('assessments.create');
        Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
        Route::get('/assessments/{assessment}/edit', [AssessmentController::class, 'edit'])->name('assessments.edit');
        Route::put('/assessments/{assessment}', [AssessmentController::class, 'update'])->name('assessments.update');
        Route::delete('/assessments/{assessment}', [AssessmentController::class, 'destroy'])->name('assessments.destroy');
    });

    // Assessment Taking Routes
    Route::post('/assessments/{assessment}/start', [ResponseController::class, 'store'])->name('assessments.start');
    Route::get('/responses/{response}', [ResponseController::class, 'show'])->name('responses.show');
    Route::post('/responses/{response}/save', [ResponseController::class, 'update'])->name('responses.save');
    Route::post('/responses/{response}/submit', [ResponseController::class, 'submit'])->name('responses.submit');
    Route::get('/responses/{response}/results', [ResponseController::class, 'results'])->name('responses.results');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
