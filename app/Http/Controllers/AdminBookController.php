<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminBookController extends Controller
{
    // List all books for Admin
    public function index()
    {
        return Inertia::render('Admin/Books/Index', [
            'books' => Book::latest()->get()
        ]);
    }

    // Show create form
    public function create()
    {
        return Inertia::render('Admin/Books/Create');
    }

    // Save new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'available_copies' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('admin.books.index')->with('message', 'Book created successfully!');
    }

    // Show the edit form
    public function edit(Book $book)
    {
        return Inertia::render('Admin/Books/Edit', [
            'book' => $book
        ]);
    }

    // Update the existing book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'available_copies' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('message', 'Book updated successfully!');
    }

    // Add this to your Admin CRUD methods section
    public function show(Book $book)
    {
        return Inertia::render('Admin/Books/Show', [
            'book' => $book
        ]);
    }

    // Delete book
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('message', 'Book deleted!');
    }
}
