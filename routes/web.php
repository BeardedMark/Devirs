<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    PageController,
    PostController,
    MarkdownController,
    JsonContentController,
    ProjectController
};
use Illuminate\Mail\Markdown;

Route::resource('projects', ProjectController::class);
Route::resource('posts', ProjectController::class);
// Pages
Route::get('/', [PageController::class, 'main'])->name('pages.main');
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contacts', [PageController::class, 'contacts'])->name('pages.contacts');
Route::get('/pages/{jsonPath}', [PageController::class, 'show'])->name('pages.show');

Route::get('/notes', [MarkdownController::class, 'index'])->name('notes.index');
Route::get('/notes/{path}', [MarkdownController::class, 'show'])->name('notes.show');
Route::get('/notes/{path}/content', [MarkdownController::class, 'content'])->name('notes.content');


