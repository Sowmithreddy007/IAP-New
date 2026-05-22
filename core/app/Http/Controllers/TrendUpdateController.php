<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrendUpdate;

class TrendUpdateController extends Controller
{
    public function index()
    {
        $trends = TrendUpdate::orderBy('created_at', 'desc')->get();
        return view('admin.trends.index', compact('trends'));
    }

    public function edit(TrendUpdate $trend)
    {
        return view('admin.trends.edit', compact('trend'));
    }

    public function update(Request $request, TrendUpdate $trend)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'status' => 'required|in:pending,published',
            'bullet_points' => 'nullable|string',
        ]);

        $bulletPoints = [];
        if ($request->bullet_points) {
            $decoded = json_decode($request->bullet_points, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $bulletPoints = $decoded;
            }
        }

        $trend->update([
            'title' => $request->title,
            'summary' => $request->summary,
            'status' => $request->status,
            'bullet_points' => $bulletPoints,
            'published_at' => $request->status === 'published' && !$trend->published_at ? now() : $trend->published_at,
        ]);

        return redirect()->route('admin.trends.index')->with('success', 'Trend update saved successfully.');
    }

    public function publish(Request $request, TrendUpdate $trend)
    {
        $trend->update([
            'status' => 'published',
            'published_at' => $trend->published_at ?: now(),
        ]);

        return redirect()->route('admin.trends.index')->with('success', 'Trend update published successfully.');
    }

    public function generate(Request $request)
    {
        // Execute the console command directly for manual trigger
        \Artisan::call('app:generate-weekly-trends');
        return redirect()->route('admin.trends.index')->with('success', 'Weekly trends generation triggered. ' . \Artisan::output());
    }
}
