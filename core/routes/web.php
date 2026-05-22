<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/roadmaps/{roadmap}', [HomeController::class, 'showRoadmap'])->name('roadmaps.show');
Route::get('/articles/{trend}', [HomeController::class, 'showArticle'])->name('articles.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\StatusCheckController;

Route::get('/status', [StatusCheckController::class, 'show'])->name('status.check');
Route::post('/status', [StatusCheckController::class, 'check'])->name('status.check.post');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoadmapController;
use App\Http\Controllers\TrendUpdateController;
use App\Http\Controllers\RoadmapSuggestionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SessionProposalController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::patch('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');

    // Roadmaps
    Route::get('/roadmaps', [RoadmapController::class, 'index'])->name('roadmaps.index');
    Route::get('/roadmaps/{roadmap}/edit', [RoadmapController::class, 'edit'])->name('roadmaps.edit');
    Route::put('/roadmaps/{roadmap}', [RoadmapController::class, 'update'])->name('roadmaps.update');

    // Trends
    Route::get('/trends', [TrendUpdateController::class, 'index'])->name('trends.index');
    Route::get('/trends/{trend}/edit', [TrendUpdateController::class, 'edit'])->name('trends.edit');
    Route::put('/trends/{trend}', [TrendUpdateController::class, 'update'])->name('trends.update');
    Route::patch('/trends/{trend}/publish', [TrendUpdateController::class, 'publish'])->name('trends.publish');
    Route::post('/trends/generate', [TrendUpdateController::class, 'generate'])->name('trends.generate');

    // Roadmap Suggestions
    Route::get('/suggestions', [RoadmapSuggestionController::class, 'index'])->name('suggestions.index');
    Route::get('/suggestions/{suggestion}', [RoadmapSuggestionController::class, 'show'])->name('suggestions.show');
    Route::patch('/suggestions/{suggestion}/apply', [RoadmapSuggestionController::class, 'apply'])->name('suggestions.apply');
    Route::patch('/suggestions/{suggestion}/discard', [RoadmapSuggestionController::class, 'discard'])->name('suggestions.discard');

    // Events (Admin CRUD)
    Route::get('/events', [EventController::class, 'adminIndex'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
});

// Student/Approved routes
Route::middleware('auth')->group(function () {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::post('/events/{event}/register', [EventController::class, 'register'])->name('events.register');

    Route::get('/proposals', [SessionProposalController::class, 'index'])->name('proposals.index');
    Route::get('/proposals/create', [SessionProposalController::class, 'create'])->name('proposals.create');
    Route::post('/proposals', [SessionProposalController::class, 'store'])->name('proposals.store');
    Route::post('/proposals/{proposal}/upvote', [SessionProposalController::class, 'upvote'])->name('proposals.upvote');
});

require __DIR__.'/auth.php';
