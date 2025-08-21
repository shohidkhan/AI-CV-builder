<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Validator;

class InterviewPreparationAssistantController extends Controller
{
    use ApiResponse;

    protected $openAiService;

    public function __construct(OpenAiService $openAiService)
    {
        // You can inject any services here if needed
        $this->openAiService = $openAiService;
    }

    public function generateInterviewPreparation(Request $request){
        $validator = Validator::make($request->all(), [
            'role' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $systemPrompt = "You are an interview preparation assistant. You will provide interview questions and answers based on the provided role. You will provide a list of common interview questions and answers that are relevant to the role.and provide the difficulty level of each question and category.";
        $userPrompt = 'Role: ' . $request->role . "\n";
        $userPrompt .= "Generate a list of common interview questions and answers for the above role. The questions should be relevant to the role and the answers should be concise and informative.";

        $response = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);

        return $this->success($response, 'Interview preparation generated successfully', 200);
    }
}
