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

        $systemPrompt = "You are an interview preparation assistant. You will provide interview questions and answers based on the provided role. You will provide a list of common interview questions and answers that are relevant to the role.and provide the difficulty level of each question and category. give the response in JSON format with the following structure:  'questions': [{ 'question': 'Question text', 'answer': 'Answer text', 'difficulty': 'easy/medium/hard', 'category': 'technical/non-technical' }] }so that i can show in accordion format.";
        $userPrompt = 'Role: ' . $request->role . "\n";
        $userPrompt .= "Generate a list of common interview questions and answers for the above role. The questions should be relevant to the role and the answers should be concise and informative.";

        $response = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);
        // return $response['questions'] ??  $this->error([], 'Failed to generate interview preparation content. Please try again later.', 500);
        return $this->success(json_decode($response, true), 'Interview preparation generated successfully', 200);
    }


    public function aiInterviewer(Request $request){
        $validator =  validator::make($request->all(), [
            'user_input' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $systemPrompt = "You are an AI interviewer.
        - Once they tell you the role, do NOT ask again.
        - Then ask one interview question at a time about that job role.
        - After each answer, say if it is correct or not. If wrong, give the correct answer, then move to the next question.
        - Keep the interview interactive.";

        $response = $this->openAiService->openAiRequest($systemPrompt, $request->user_input);
        // return $response['questions'] ??  $this->error([], 'Failed to generate interview preparation content. Please try again later.', 500);
        return $this->success($response,  'Interview preparation generated successfully', 200);
    }
}
