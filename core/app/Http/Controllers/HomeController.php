<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roadmap;

use App\Models\TrendUpdate;

class HomeController extends Controller
{
    public function index()
    {
        $roadmaps = Roadmap::orderBy('year')->get();
        $latestTrend = TrendUpdate::where('status', 'published')->orderBy('published_at', 'desc')->first();
        
        return view('welcome', compact('roadmaps', 'latestTrend'));
    }

    public function showRoadmap(Roadmap $roadmap)
    {
        return view('roadmaps.show', compact('roadmap'));
    }

    public function showArticle(TrendUpdate $trend)
    {
        if (!$trend->article || $trend->status !== 'published') {
            abort(404);
        }
        
        $parsedown = new \Parsedown();
        $htmlContent = $parsedown->text($trend->article->content);

        return view('articles.show', compact('trend', 'htmlContent'));
    }
}
