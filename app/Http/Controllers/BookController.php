<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;

class BookController extends Controller
{
    /**
     * PUBLIC / USER METHODS
     */
    public function welcome()
    {
        return Inertia::render('Welcome', [
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
            'laravelVersion' => Application::VERSION,
            'phpVersion' => PHP_VERSION,
            'books' => Book::latest()->get(),
        ]);
    }

    /**
     * Display a listing of books for the public.
     */
    public function index()
    {
        return Inertia::render('Books/Index', [
            'books' => Book::latest()->get(),
            'canLogin' => Route::has('login'),
            'canRegister' => Route::has('register'),
        ]);
    }

    public function dashboard()
    {
        return Inertia::render('Dashboard', [
            'myLoans' => Borrowing::where('user_id', Auth::id())
                ->whereNull('returned_at')
                ->with('book')
                ->get(),
        ]);
    }

    public function borrow(Book $book)
    {
        if ($book->available_copies > 0) {
            Borrowing::create([
                'user_id' => Auth::id(),
                'book_id' => $book->id,
            ]);

            $book->decrement('available_copies');
            return back()->with('message', 'Book borrowed successfully!');
        }
        return back()->with('error', 'No copies available.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== Auth::id()) {
            abort(403);
        }

        $borrowing->update(['returned_at' => now()]);
        $borrowing->book->increment('available_copies');

        return back()->with('message', 'Book returned successfully!');
    }

    /**
     * ADMIN CRUD METHODS
     */

    public function adminIndex()
    {
        return Inertia::render('Admin/Books/Index', [
            'books' => Book::latest()->get()
        ]);
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book)
    {
        return Inertia::render('Admin/Books/Show', [
            'book' => $book
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Books/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'available_copies' => 'required|integer|min:0',
            // Added ISBN validation to satisfy your database constraint
            'isbn' => 'nullable|string|unique:books,isbn',
        ]);

        // If your migration requires ISBN but your form doesn't have it,
        // we generate a temporary one or ensure it's passed as null.
        if (empty($validated['isbn'])) {
            $validated['isbn'] = 'TEMP-' . time() . '-' . rand(100, 999);
        }

        // Sync total_copies with available_copies for new books
        $validated['total_copies'] = $validated['available_copies'];

        Book::create($validated);

        return redirect()->route('admin.books.index')->with('message', 'Book added successfully!');
    }

    public function edit(Book $book)
    {
        return Inertia::render('Admin/Books/Edit', [
            'book' => $book
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'available_copies' => 'required|integer|min:0',
            'isbn' => 'nullable|string|unique:books,isbn,' . $book->id,
        ]);

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('message', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('message', 'Book deleted successfully!');
    }
}
