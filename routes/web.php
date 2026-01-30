<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::resource('workspace', \App\Http\Controllers\WorkspaceController::class)
    ->middleware(['auth', 'verified']);

Route::resource('workspace.projects', \App\Http\Controllers\ProjectController::class)
    ->shallow()
    ->middleware(['auth', 'verified']);

Route::post('/projects/{project}/statuses', [\App\Http\Controllers\TaskStatusController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('projects.statuses.store');

Route::delete('/statuses/{status}', [\App\Http\Controllers\TaskStatusController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('statuses.destroy');

Route::put('/tasks/reorder', [\App\Http\Controllers\TaskController::class, 'reorder'])
    ->middleware(['auth', 'verified'])
    ->name('tasks.reorder');

Route::resource('projects.tasks', \App\Http\Controllers\TaskController::class)
    ->shallow()
    ->middleware(['auth', 'verified']);

Route::post('/tasks/{task}/comments', [\App\Http\Controllers\TaskCommentController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('tasks.comments.store');

Route::delete('/comments/{comment}', [\App\Http\Controllers\TaskCommentController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('comments.destroy');

Route::post('/workspace/{workspace}/members', [\App\Http\Controllers\WorkspaceMemberController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('workspace.members.store');

Route::delete('/workspace/{workspace}/members/{member}', [\App\Http\Controllers\WorkspaceMemberController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('workspace.members.destroy');

Route::get('/workspace/{workspace}/calendar', [\App\Http\Controllers\EventController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('workspace.calendar');

Route::post('/workspace/{workspace}/events', [\App\Http\Controllers\EventController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('workspace.events.store');

Route::put('/events/{event}', [\App\Http\Controllers\EventController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('events.update');

Route::delete('/events/{event}', [\App\Http\Controllers\EventController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('events.destroy');

Route::get('/users/search', function (\Illuminate\Http\Request $request) {
    $query = $request->input('query');
    return \App\Models\User::where('name', 'like', "%{$query}%")
        ->orWhere('email', 'like', "%{$query}%")
        ->limit(10)
        ->get(['id', 'name', 'email']); // Return minimal data
})->middleware(['auth', 'verified']);

require __DIR__.'/settings.php';
