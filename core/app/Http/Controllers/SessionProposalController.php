<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SessionProposal;

class SessionProposalController extends Controller
{
    public function index()
    {
        // View for students to see proposals and vote
        // Load proposals with upvote counts and a boolean indicating if the current user voted
        $user = request()->user();
        $proposals = SessionProposal::withCount('upvotes')->orderByDesc('upvotes_count')->get();

        // Attach a custom attribute to check if current user voted
        foreach ($proposals as $proposal) {
            $proposal->user_has_voted = $proposal->upvotes()->where('user_id', $user->id)->exists();
        }

        return view('proposals.index', compact('proposals'));
    }

    public function create()
    {
        return view('proposals.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        SessionProposal::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('proposals.index')->with('success', 'Session proposal submitted successfully.');
    }

    public function upvote(Request $request, SessionProposal $proposal)
    {
        $user = $request->user();

        // Toggle upvote
        $upvote = $proposal->upvotes()->where('user_id', $user->id)->first();

        if ($upvote) {
            $upvote->delete();
            return redirect()->back()->with('success', 'Upvote removed.');
        } else {
            $proposal->upvotes()->create(['user_id' => $user->id]);
            return redirect()->back()->with('success', 'Proposal upvoted!');
        }
    }
}
