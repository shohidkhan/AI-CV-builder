<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Smalot\PdfParser\Parser;
use Illuminate\Http\Request;
use Validator;

class JobMatchController extends Controller
{
    use ApiResponse;

    protected $openAiService;
    public function __construct(){
        $this->openAiService = new OpenAiService();
    }
    public function jobMatching(Request $request){

        if (!$request->has('url') && !$request->hasFile('file')) {
            return $this->error([],'You must provide either a PDF file or a valid URL.',422);
        }

        $validator = Validator::make($request->all(), [
           'link' => 'nullable|url',
           'file' => 'nullable|mimes:pdf',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }



        if($request->hasFile('file')){
            $pdfParser = new Parser();
            $pdf = $pdfParser->parseFile($request->file('file')->getPathname());
            $text = $pdf->getText();
            $content = substr($text, 0, 4000); // limit for OpenAI
            $inputType = "PDF File";
        }



        $systemPrompt = <<<EOT
            You are a job matching assistant.
            - You will be provide job details in text format and resume in text format of the current user.
            - You have to scan the resume and job details and match the resume to the job details.
            - You have to match the resume to the job details  such skills, experience, education tone/culture matched and you have to give percentage of match. in the object format in json. "matched": { "skills": 80, "experience": 90, "education": 70, "tone": 90 }

            - Now you have to provide details of the job such as position of the in position_name, company_name, deadline, location, employment_type, experience_level in the object format in json. "job": { "position_name": "Software Engineer", "company_name": "ABC Corp", "deadline": "2023-12-31", "location": "San Francisco, CA", "employment_type": "Full-time", "experience_level": "Mid-level" }

            - Now you have to provide suggestions of  improvement of resume in the object format in json filed title and suggestions for each improvement.
            - Now you have to make a cover letter based on  job details in the object format in json.
            EOT;


        $latestResume =  Document::where('user_id',auth()->id())->where('document_type','resume')->latest()->first();
        if(!$latestResume){
            return $this->error([], 'Create your resume first.', 404);
        }
        $resumeParser = new Parser();
        // dd(public_path( $latestResume->document_file));
        // If document_file stores the file path:
        $pdf = $resumeParser->parseFile(public_path( $latestResume->document_file));

        // If it's an UploadedFile instance (unlikely here), then:
        // $pdf = $parser->parseFile($latestResume->document_file->getPathname());

        $resumeText = $pdf->getText();
        $resumeContent = substr($resumeText, 0, 4000); // limit for OpenAI

        // return $resumeContent;

        $userPrompt = <<<EOT
            Job Details: $content
            Resume: $resumeContent
            EOT;


        $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);

        return json_decode($openAiResponse, true);



    }

}
