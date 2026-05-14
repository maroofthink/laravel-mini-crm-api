<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ClientController;
use App\Http\Controllers\API\ClientDocumentController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\NoteController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\TaskController;
use Illuminate\Support\Facades\Route;

// ─── Public: Authentication ──────────────────────────────────────────────────

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ─── Protected ───────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Clients
    Route::apiResource('clients', ClientController::class);

    // Client Documents (nested under clients)
    Route::prefix('clients/{client}/documents')->group(function () {
        Route::get('/',                        [ClientDocumentController::class, 'index']);
        Route::post('/',                       [ClientDocumentController::class, 'store']);
        Route::get('/{document}/download',     [ClientDocumentController::class, 'download']);
        Route::delete('/{document}',           [ClientDocumentController::class, 'destroy']);
    });

    // Projects
    Route::apiResource('projects', ProjectController::class);

    // Tasks
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::apiResource('tasks', TaskController::class);

    // Notes
    Route::post('/notes',           [NoteController::class, 'store']);
    Route::get('/notes/{note}',     [NoteController::class, 'show']);
    Route::put('/notes/{note}',     [NoteController::class, 'update']);
    Route::delete('/notes/{note}',  [NoteController::class, 'destroy']);
});
