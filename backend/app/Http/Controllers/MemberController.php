<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // List all members
    public function index()
    {
        $members = Member::orderBy('created_at', 'desc')->get();
        return response()->json($members);
    }

    // Create new member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'school_id' => 'nullable|string|max:100',
        ]);
        $member = Member::create($validated);
        return response()->json($member, 201);
    }

    // Show member
    public function show(Member $member)
    {
        return response()->json($member);
    }

    // Update member
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', Rule::unique('members')->ignore($member->id)],
            'school_id' => 'nullable|string|max:100',
        ]);
        $member->update($validated);
        return response()->json($member);
    }

    // Delete member only if no outstanding borrows
    public function destroy(Member $member)
    {
        if ($member->transactions()->whereNull('return_date')->exists()) {
            return response()->json(['error' => 'Member has unreturned borrowed books'], 400);
        }
        $member->delete();
        return response()->json(['message' => 'Member deleted']);
    }
}
