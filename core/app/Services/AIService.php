<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AIService
{
    /**
     * Generate text using Pollinations.ai free text endpoint.
     * 
     * @param string $prompt
     * @param bool $jsonResponse
     * @return string|array|null
     */
    public function generate(string $prompt, bool $jsonResponse = false)
    {
        try {
            $systemInstruction = "You are a senior technical advisor. Provide clear, professional advice.";
            if ($jsonResponse) {
                $systemInstruction .= " You must respond ONLY with valid JSON.";
                $prompt .= "\n\nProvide the response strictly as valid JSON without any markdown formatting like ```json or ```.";
            }

            // Using Pollinations.ai text endpoint. It accepts GET or POST. We'll use POST for larger prompts.
            $response = Http::timeout(30)->post('https://text.pollinations.ai/', [
                'messages' => [
                    ['role' => 'system', 'content' => $systemInstruction],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'model' => 'openai', // Pollinations uses this as a default router for their free models
                'jsonMode' => $jsonResponse
            ]);

            if ($response->successful()) {
                $content = $response->body();
                
                if ($jsonResponse) {
                    $decoded = json_decode($content, true);
                    return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
                }
                
                return $content;
            }
        } catch (\Exception $e) {
            // Log error
            \Log::error('AI Service Error: ' . $e->getMessage());
        }

        return null;
    }
}
