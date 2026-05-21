<?php

use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/ui/books', [BookController::class, 'uiIndex'])->name('books.ui');
// create booook
Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
// store
Route::post('/books', [BookController::class, 'store'])->name('books.store');
// edit
Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
// update
Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
//Delete
Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');




