<?php

namespace App\Services;

use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;

class OpenAiService{

    use ApiResponse;


	// Add your service methods here

    public function openAiRequest($systemPrompt, $userPrompt,$timeOut=120){
        $client = new Client([
            'timeout' => $timeOut,        // wait up to 120s
            'connect_timeout' => 30,      // connection timeout
        ]);

        // $response = Http::withHeaders(headers: [
        //     'Authorization' => 'Bearer ' . config('services.openAI.api_key'),
        //     ])->post('https://api.openai.com/v1/chat/completions', [
        //         'model' => 'gpt-4.1',
        //         'messages' => [
        //             ['role' => 'system', 'content' => $systemPrompt],
        //             ['role' => 'user', 'content' => $userPrompt],
        //         ],
        //         'temperature' => 0.3,
        //     ]);
         $response = $client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . config('services.openAI.api_key'),
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'model' => 'gpt-4.1',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
                'temperature' => 0.2,
            ],
        ]);
        $result = json_decode($response->getBody(), true);
        return $result['choices'][0]['message']['content'] ?? '';

        if ($response->failed()) {
            return $this->error([], 'Failed to analyze  content. Please try again later.', 500);
        }
        $content= $response['choices'][0]['message'] ['content']?? '';

        return $content;
    }
}
