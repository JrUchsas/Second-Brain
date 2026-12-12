<?php

use App\Http\Controllers\AskController;
use App\Http\Controllers\NotebookController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('notes.index');
    }

    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('notes.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Notes & AI Features
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/search', [NoteController::class, 'search'])->name('notes.search');
    Route::post('/notes/import', [NoteController::class, 'import'])->name('notes.import');
    Route::post('/notes/bulk-action', [NoteController::class, 'bulkAction'])->name('notes.bulk');

    // Trash & Soft-Delete Recovery
    Route::get('/notes/trash', [NoteController::class, 'trash'])->name('notes.trash');
    Route::delete('/notes/trash/empty', [NoteController::class, 'emptyTrash'])->name('notes.trash.empty');
    Route::post('/notes/{id}/restore', [NoteController::class, 'restore'])->name('notes.restore');
    Route::delete('/notes/{id}/force', [NoteController::class, 'forceDelete'])->name('notes.force-delete');

    // Single Note Operations
    Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show');
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])->name('notes.edit');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::post('/notes/{note}/reanalyze', [NoteController::class, 'reanalyze'])->name('notes.reanalyze');
    Route::post('/notes/{note}/revisions/{revision}/restore', [NoteController::class, 'restoreRevision'])->name('notes.revisions.restore');
    Route::patch('/notes/{note}/tasks/{index}', [NoteController::class, 'toggleTask'])->name('notes.tasks.toggle');
    Route::patch('/notes/{note}/pin', [NoteController::class, 'togglePin'])->name('notes.pin');
    Route::get('/notes/{note}/export', [NoteController::class, 'export'])->name('notes.export');
    Route::get('/notes/{note}/status', [NoteController::class, 'status'])->name('notes.status');
    Route::patch('/notes/{note}/notebook', [NoteController::class, 'updateNotebook'])->name('notes.notebook');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    // Notebooks & Categories
    Route::post('/notebooks', [NotebookController::class, 'store'])->name('notebooks.store');
    Route::patch('/notebooks/{notebook}', [NotebookController::class, 'update'])->name('notebooks.update');
    Route::delete('/notebooks/{notebook}', [NotebookController::class, 'destroy'])->name('notebooks.destroy');

    // Tag Directory & Management
    Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
    Route::patch('/tags/{tag}', [TagController::class, 'update'])->name('tags.update');
    Route::delete('/tags/{tag}', [TagController::class, 'destroy'])->name('tags.destroy');

    // Ask Your Second Brain (Q&A)
    Route::get('/ask', [AskController::class, 'index'])->name('ask.index');
    Route::post('/ask', [AskController::class, 'ask'])->name('ask.query');

    // Interactive 2D Knowledge Graph
    Route::get('/graph', [NoteController::class, 'graph'])->name('graph');
    Route::get('/graph/data', [NoteController::class, 'graphData'])->name('graph.data');

    // User Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
