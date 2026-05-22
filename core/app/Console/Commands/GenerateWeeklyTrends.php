<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TrendDataFetcherService;
use App\Services\AIService;
use App\Models\TrendUpdate;
use App\Models\Roadmap;
use App\Models\RoadmapSuggestion;
use App\Models\Article;

class GenerateWeeklyTrends extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-weekly-trends';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch trends and use AI to generate summaries and roadmap suggestions.';

    /**
     * Execute the console command.
     */
    public function handle(TrendDataFetcherService $fetcher, AIService $ai)
    {
        $this->info("Fetching trend data...");
        $data = $fetcher->fetchAllTrends();

        $this->info("Generating trend summary via AI...");
        
        $prompt = "Based on the following data points gathered from the tech industry this week:\n";
        $prompt .= json_encode($data, JSON_PRETTY_PRINT) . "\n\n";
        $prompt .= "Generate a concise, engaging summary (max 3 paragraphs) of what is trending in the tech industry right now. \n";
        $prompt .= "Then, provide a JSON structure containing:\n";
        $prompt .= "- 'title': A catchy title for the update.\n";
        $prompt .= "- 'summary': The generated summary text.\n";
        $prompt .= "- 'bullet_points': An object with the following keys and values:\n";
        $prompt .= "  - 'tech': An array of 2 short bullet points (strings) highlighting specific trending technologies, tools, or frameworks.\n";
        $prompt .= "  - 'use_cases': An array of 2 short bullet points (strings) highlighting real-world applications or industry use cases.\n";
        $prompt .= "  - 'market': An array of 2 short bullet points (strings) highlighting job market impact, emerging roles, or hiring trends.\n";
        $prompt .= "  - 'actions': An array of 2 short bullet points (strings) highlighting actionable learning tasks or projects students can build.";
        
        $response = $ai->generate($prompt, true);

        if (!$response || !isset($response['title']) || !isset($response['summary'])) {
            $this->error("Failed to generate trend update or invalid JSON format.");
            return;
        }

        $trendUpdate = TrendUpdate::create([
            'title' => $response['title'],
            'summary' => $response['summary'],
            'bullet_points' => $response['bullet_points'] ?? [],
            'status' => 'pending', // Awaiting admin approval
        ]);
        
        $this->info("Trend update created and marked as pending.");

        // Generating Deep Dive Article
        $this->info("Generating deep dive article...");
        $articlePrompt = "Write a comprehensive, engaging deep-dive article in Markdown format about the following tech trend summary:\n";
        $articlePrompt .= $response['summary'] . "\n\n";
        $articlePrompt .= "The article should include an introduction, key concepts, impact on the industry, and a conclusion. Do not wrap the response in ```markdown.";
        
        $articleContent = $ai->generate($articlePrompt, false);
        
        if ($articleContent) {
            Article::create([
                'trend_update_id' => $trendUpdate->id,
                'content' => $articleContent,
            ]);
            $this->info("Deep dive article generated.");
        } else {
            $this->warn("Failed to generate deep dive article.");
        }

        // Generating Roadmap Suggestions
        $this->info("Generating roadmap suggestions...");
        $roadmaps = Roadmap::all();

        $recentApproved = RoadmapSuggestion::where('status', 'approved')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
            
        $feedbackContext = "";
        if ($recentApproved->isNotEmpty()) {
            $feedbackContext = "For context on admin preferences, here are recent changes the admin approved:\n";
            foreach ($recentApproved as $approved) {
                $feedbackContext .= "- Reason: {$approved->reason}\n";
            }
            $feedbackContext .= "\nTake this into account when making suggestions.\n\n";
        }

        foreach ($roadmaps as $roadmap) {
            $suggestionPrompt = "You are a technical curriculum advisor. Based on current industry trends:\n";
            $suggestionPrompt .= json_encode($data) . "\n\n";
            $suggestionPrompt .= $feedbackContext;
            $suggestionPrompt .= "The current learning roadmap for Year {$roadmap->year} engineering students is:\n";
            $suggestionPrompt .= json_encode($roadmap->structure, JSON_PRETTY_PRINT) . "\n\n";
            $suggestionPrompt .= "Suggest a meaningful modification (addition or replacement of a node) to keep the curriculum relevant. ";
            $suggestionPrompt .= "Return ONLY valid JSON with two keys: 'proposed_structure' (the complete, modified JSON structure tree) and 'reason' (a short explanation).";

            $suggestionResponse = $ai->generate($suggestionPrompt, true);

            if ($suggestionResponse && isset($suggestionResponse['proposed_structure'])) {
                RoadmapSuggestion::create([
                    'roadmap_id' => $roadmap->id,
                    'proposed_structure' => $suggestionResponse['proposed_structure'],
                    'reason' => $suggestionResponse['reason'] ?? 'AI suggested modification based on recent trends.',
                    'status' => 'pending'
                ]);
                $this->info("Generated suggestion for Year {$roadmap->year} roadmap.");
            } else {
                $this->warn("Failed to generate suggestion for Year {$roadmap->year}.");
            }
        }

        $this->info("Weekly trends generation completed successfully.");
    }
}
