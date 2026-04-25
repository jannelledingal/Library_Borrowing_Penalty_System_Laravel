<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Penalty;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Handle all operations related to penalties.
 */
class PenaltyController extends Controller
{
    /**
     * Display a listing of the penalties.
     *
     * @return View
     */
    public function index()
    {
        // Get all penalties with related borrowing, book, and member, paginated
        $penalties = Penalty::with(['borrowing.book', 'borrowing.member'])->paginate(15);

        // Pass the penalties to the view
        return view('penalties.index', compact('penalties'));
    }

    /**
     * Show the form for creating a new penalty.
     * Note: Penalties are usually created automatically when a book is returned late.
     * This is for manual creation if needed.
     */
    public function create(): View
    {
        // Get all borrowings that have not been returned or are overdue for manual penalty creation
        $borrowings = Borrowing::where('status', '!=', 'Returned')
            ->orWhere(function ($query) {
                $query->where('status', 'Returned')
                    ->whereColumn('return_date', '>', 'due_date');
            })
            ->with(['book', 'member'])
            ->get();

        return view('penalties.create', compact('borrowings'));
    }

    /**
     * Store a newly created penalty in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_status' => ['required', Rule::in(['Paid', 'Unpaid'])],
        ]);

        // Create a new penalty record
        Penalty::create($validated);

        // Redirect to the penalties index page with a success message
        return Redirect::route('penalties.index')
            ->with('success', 'Penalty record created successfully.');
    }

    /**
     * Display the specified penalty.
     */
    public function show(Penalty $penalty): View
    {
        return view('penalties.show', compact('penalty'));
    }

    /**
     * Show the form for editing the specified penalty.
     */
    public function edit(Penalty $penalty): View
    {
        return view('penalties.edit', compact('penalty'));
    }

    /**
     * Update the specified penalty in storage.
     */
    public function update(Request $request, Penalty $penalty): RedirectResponse
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_status' => ['required', Rule::in(['Paid', 'Unpaid'])],
        ]);

        // Update the penalty record
        $penalty->update($validated);

        // Redirect to the penalties index page with a success message
        return Redirect::route('penalties.index')
            ->with('success', 'Penalty record updated successfully.');
    }

    /**
     * Remove the specified penalty from storage.
     */
    public function destroy(Penalty $penalty): RedirectResponse
    {
        // Delete the penalty record
        $penalty->delete();

        // Redirect to the penalties index page with a success message
        return Redirect::route('penalties.index')
            ->with('success', 'Penalty record deleted successfully.');
    }
}