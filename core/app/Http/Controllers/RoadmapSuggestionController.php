<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoadmapSuggestion;

class RoadmapSuggestionController extends Controller
{
    public function index()
    {
        $suggestions = RoadmapSuggestion::with('roadmap')->orderBy('created_at', 'desc')->get();
        return view('admin.suggestions.index', compact('suggestions'));
    }

    public function show(RoadmapSuggestion $suggestion)
    {
        return view('admin.suggestions.show', compact('suggestion'));
    }

    public function apply(Request $request, RoadmapSuggestion $suggestion)
    {
        // Apply the AI's proposed structure to the actual roadmap
        $roadmap = $suggestion->roadmap;
        $roadmap->update([
            'structure' => $suggestion->proposed_structure
        ]);

        $suggestion->update(['status' => 'approved']);

        return redirect()->route('admin.suggestions.index')->with('success', 'Suggestion applied to the roadmap successfully.');
    }

    public function discard(Request $request, RoadmapSuggestion $suggestion)
    {
        $suggestion->update(['status' => 'rejected']);
        return redirect()->route('admin.suggestions.index')->with('success', 'Suggestion discarded.');
    }
}
