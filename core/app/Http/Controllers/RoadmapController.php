<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roadmap;

class RoadmapController extends Controller
{
    public function index()
    {
        $roadmaps = Roadmap::orderBy('year')->get();
        return view('admin.roadmaps.index', compact('roadmaps'));
    }

    public function edit(Roadmap $roadmap)
    {
        return view('admin.roadmaps.edit', compact('roadmap'));
    }

    public function update(Request $request, Roadmap $roadmap)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'structure' => 'required|json',
        ]);

        $roadmap->update([
            'title' => $request->title,
            'structure' => json_decode($request->structure, true),
        ]);

        return redirect()->route('admin.roadmaps.index')->with('success', 'Roadmap updated successfully.');
    }
}
