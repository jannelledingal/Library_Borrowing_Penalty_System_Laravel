<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

/**
 * Handle all operations related to books.
 */
class BookController extends Controller
{
    /**
     * Display a listing of the books.
     *
     * @return View
     */
    public function index()
    {
        // Get all books with pagination (15 per page)
        $books = Book::paginate(15);

        // Pass the books to the view
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new book.
     */
    public function create(): View
    {
        return view('books.create');
    }

    /**
     * Store a newly created book in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'copies' => 'required|integer|min:1',
        ]);

        // Create a new book record
        Book::create($validated);

        // Redirect to the books index page with a success message
        return Redirect::route('books.index')
            ->with('success', 'Book created successfully.');
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book): View
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified book.
     */
    public function edit(Book $book): View
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified book in storage.
     */
    public function update(Request $request, Book $book): RedirectResponse
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'copies' => 'required|integer|min:1',
        ]);

        // Update the book record
        $book->update($validated);

        // Redirect to the books index page with a success message
        return Redirect::route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    /**
     * Remove the specified book from storage.
     */
    public function destroy(Book $book): RedirectResponse
    {
        // Delete the book record
        $book->delete();

        // Redirect to the books index page with a success message
        return Redirect::route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}