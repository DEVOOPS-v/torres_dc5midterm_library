<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// The landing page - displays books to everyone
Route::get('/', [BookController::class, 'welcome'])->name('welcome');

Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');


/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // --- User Dashboard ---
    Route::get('/dashboard', [BookController::class, 'dashboard'])->name('dashboard');


    Route::get('/books', [BookController::class, 'index'])->name('books.index');


    // --- User Library Actions ---
    Route::post('/books/{book}/borrow', [BookController::class, 'borrow'])->name('books.borrow');
    Route::post('/borrowings/{borrowing}/return', [BookController::class, 'returnBook'])->name('books.return');

    // --- Profile Management ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin CRUD Routes
    |--------------------------------------------------------------------------
    | Prefixed with 'admin' (e.g., /admin/books)
    | Named with 'admin.' (e.g., route('admin.books.index'))
    */
    Route::prefix('admin')->name('admin.')->group(function () {
        // List all books
        Route::get('/books', [BookController::class, 'adminIndex'])->name('books.index');

        // Create new book
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');

        // FIX: Removed /admin prefix and changed name to just 'books.show'
        // This will result in /admin/books/{book} and route('admin.books.show')
        Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

        // Edit existing book
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');

        // Delete book
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    });
});

require __DIR__ . '/auth.php';
