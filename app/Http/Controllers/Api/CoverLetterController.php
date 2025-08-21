<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CoverLetterController extends Controller
{
    use ApiResponse;

    protected $openAiService;
    public function __construct(OpenAiService $openAiService)
    {
        $this->openAiService = $openAiService;

    }

    public function generateCoverLetter(Request $request){
        $validator =  Validator::make($request->all(), [
            'job_title' => 'required|string',
            'company_name' => 'required|string',
            'job_description' => 'required|string',
            'position' => 'required|string',
            'skills' => 'required|string',
            'education' => 'required|string',
            'experience' => 'required|string',
        ]);


        if ($validator->fails()) {
            return $this->error($validator->errors(),$validator->errors()->first(), 422);
        }

        $systemPrompt  = "You are a cover letter generator. You will generate a cover letter based on the provided information. The cover letter should be professional, concise, and tailored to the job description provided.";
        // dd(auth()->user()->name);
        $userPrompt  = 'My name is ' . auth()->user()->name. "\n" .
        "Job Title: " . $request->job_title . "\n" .
        "Company Name: " . $request->company_name . "\n" .
        "Job Description: " . $request->job_description . "\n" .
        "Position: " . $request->position . "\n" .
        "Skills: " . $request->skills . "\n" .
        "Education: " . $request->education . "\n" .
        "Experience: " . $request->experience . "\n";

        $userPrompt .= "Generate a cover letter for the above job application. The cover letter should be professional, concise, and tailored to the job description provided.";


        $response  = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);
        return $this->success($response, 'Cover letter generated successfully.',200);
    }
}
