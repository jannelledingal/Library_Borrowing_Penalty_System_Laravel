<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Handle all operations related to members.
 */
class MemberController extends Controller
{
    /**
     * Display a listing of the members.
     *
     * @return View
     */
    public function index()
    {
        // Get all members with pagination (15 per page)
        $members = Member::paginate(15);

        // Pass the members to the view
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new member.
     *
     * @return View
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Store a newly created member in storage.
     *
     * @return RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:members',
            'phone' => 'nullable|string|max:20',
        ]);

        // Create a new member record
        Member::create($validated);

        // Redirect to the members index page with a success message
        return Redirect::route('members.index')
            ->with('success', 'Member created successfully.');
    }

    /**
     * Display the specified member.
     *
     * @return View
     */
    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified member.
     *
     * @return View
     */
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified member in storage.
     *
     * @return RedirectResponse
     */
    public function update(Request $request, Member $member)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('members')->ignore($member->id)],
            'phone' => 'nullable|string|max:20',
        ]);

        // Update the member record
        $member->update($validated);

        // Redirect to the members index page with a success message
        return Redirect::route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified member from storage.
     *
     * @return RedirectResponse
     */
    public function destroy(Member $member)
    {
        // Delete the member record
        $member->delete();

        // Redirect to the members index page with a success message
        return Redirect::route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}