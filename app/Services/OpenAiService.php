<?php

namespace App\Services;

use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Http;

class OpenAiService{

    use ApiResponse;

	// Add your service methods here

    public function openAiRequest($systemPrompt, $userPrompt){

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openAI.api_key'),
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
                'temperature' => 0.3,
            ]);
        if ($response->failed()) {
            return $this->error([], 'Failed to analyze  content. Please try again later.', 500);
        }
        $content= $response['choices'][0]['message'] ['content']?? '';

        return $content;
    }
}
