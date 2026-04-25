<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Handle all operations related to book borrowings.
 */
class BorrowingController extends Controller
{
    /**
     * Display a listing of the borrowings.
     *
     * @return View
     */
    public function index()
    {
        // Get all borrowings with related book and member, paginated
        $borrowings = Borrowing::with(['book', 'member'])->paginate(15);

        // Pass the borrowings to the view
        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new borrowing.
     *
     * @return View
     */
    public function create()
    {
        // Get all available books (with copies > 0) and all members for the form
        $availableBooks = Book::where('copies', '>', 0)->get(['id', 'title', 'author']);
        $members = Member::all(['id', 'name']);

        return view('borrowings.create', compact('availableBooks', 'members'));
    }

    /**
     * Store a newly created borrowing in storage.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        // Check if the book has available copies
        $book = Book::find($validated['book_id']);
        if ($book->copies < 1) {
            return Redirect::back()
                ->withInput()
                ->with('error', 'No copies available for this book.');
        }

        // Decrease the book copies
        $book->decrement('copies');

        // Set the status to 'Borrowed' by default
        $validated['status'] = 'Borrowed';

        // Create the borrowing record
        Borrowing::create($validated);

        // Redirect to the borrowings index page with a success message
        return Redirect::route('borrowings.index')
            ->with('success', 'Borrowing record created successfully.');
    }

    /**
     * Display the specified borrowing.
     *
     * @return View
     */
    public function show(Borrowing $borrowing)
    {
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Show the form for editing the specified borrowing.
     *
     * @return View
     */
    public function edit(Borrowing $borrowing)
    {
        // Get all members for the form (book cannot be changed in this simple version)
        $members = Member::all(['id', 'name']);

        return view('borrowings.edit', compact('borrowing', 'members'));
    }

    /**
     * Update the specified borrowing in storage.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, Borrowing $borrowing)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
            'return_date' => 'nullable|date|after_or_equal:borrow_date',
            'status' => ['required', Rule::in(['Borrowed', 'Returned', 'Overdue'])],
        ]);

        // If the book is being returned (status changed to Returned) and it was not returned before
        if ($validated['status'] === 'Returned' && $borrowing->status !== 'Returned') {
            // Increase the book copies when returning
            $book = Book::find($borrowing->book_id);
            $book->increment('copies');

            // Set the return date if not provided
            if (empty($validated['return_date'])) {
                $validated['return_date'] = Carbon::now()->toDateString();
            }
        }

        // Update the borrowing record
        $borrowing->update($validated);

        // Redirect to the borrowings index page with a success message
        return Redirect::route('borrowings.index')
            ->with('success', 'Borrowing record updated successfully.');
    }

    /**
     * Remove the specified borrowing from storage.
     *
     * @return RedirectResponse
     */
    public function destroy(Borrowing $borrowing)
    {
        // If the book is not returned, we need to return the copy to the inventory
        if ($borrowing->status !== 'Returned') {
            $book = Book::find($borrowing->book_id);
            $book->increment('copies');
        }

        // Delete the borrowing record
        $borrowing->delete();

        // Redirect to the borrowings index page with a success message
        return Redirect::route('borrowings.index')
            ->with('success', 'Borrowing record deleted successfully.');
    }
}