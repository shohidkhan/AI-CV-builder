<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\JobMatch;
use App\Models\RecentActivity;
use App\Models\ResumeTemplate;
use App\Models\User;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Smalot\PdfParser\Parser;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;
use Validator;

class JobMatchController extends Controller
{
    use ApiResponse;

    protected $openAiService;
    public function __construct(){
        $this->openAiService = new OpenAiService();
    }
    public function jobMatching(Request $request){

        // if (!$request->has('url') && !$request->hasFile('file')) {
        //     return $this->error([],'You must provide either a PDF file or a valid URL.',422);
        // }

        $validator = Validator::make($request->all(), [
           'job_description' => 'required|string',
           'file' => 'required|mimes:pdf',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }


        $userId  = auth()->user()->id;

        $user = User::with('subscription')->find($userId);


        // if($user->is_subscribed == null){
        //     return $this->error([], 'Please upgrade your plan to continue', 404);
        // }

        // if($user->is_subscribed == true  && $user->subscription->subscription_type == 'basic'){
        //     return $this->error([],'Please upgrade your plan to continue', 404);
        // }



        if($request->hasFile('file')){
            $pdfParser = new Parser();
            $pdf = $pdfParser->parseFile($request->file('file')->getPathname());
            $text = $pdf->getText();
            $content = substr($text, 0, 4000); // limit for OpenAI
            $inputType = "PDF File";
        }


        // return [
        //     'job_description' => $request->job_description,
        //     'resumeText' => $content,
        // ];



        $systemPrompt = <<<EOT
            You are a job matching assistant.
            - You will be provide job details in text format and resume in text format of the current user.
            - You have to scan the resume and job details and match the resume to the job details.
            - You have to match the resume to the job details  such skills, experience, education tone/culture matched and you have to give percentage of match. in the object format in json. "matched": { "skills": 80, "experience": 90, "education": 70, "tone": 90 }

            - Now you have to provide details of the job such as position of the in position_name, company_name, deadline, location, employment_type, experience_level in the object format in json. if you do not get anything return null. "job": { "position_name": "Software Engineer", "company_name": "ABC Corp", "deadline": "2023-12-31", "location": "San Francisco, CA", "employment_type": "Full-time", "experience_level": "Mid-level" }

            - Now you have to provide suggestions of  improvement of resume in the object format in json the variable is improvement_suggestions. filed title and suggestions for each improvement.
            - Now you have to make a cover letter based on  job details in the object format in json.
            - From the resume of the current user you have to take everything in the object format in json  and give it to the user. data should in the resume_data.
            EOT;


        // $latestResume =  Document::where('user_id',auth()->id())->where('document_type','resume')->latest()->first();
        // if(!$latestResume){
        //     return $this->error([], 'Create your resume first.', 404);
        // }
        // $resumeParser = new Parser();
        // dd(public_path( $latestResume->document_file));
        // If document_file stores the file path:
        // $pdf = $resumeParser->parseFile(public_path( $request->document_file));

        // If it's an UploadedFile instance (unlikely here), then:
        // $pdf = $parser->parseFile($latestResume->document_file->getPathname());

        // $resumeText = $pdf->getText();
        // $resumeContent = substr($resumeText, 0, 4000); // limit for OpenAI

        // return $resumeContent;

        $userPrompt = <<<EOT
            Job Details: $request->job_description
            Resume: $content
            EOT;


        $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);

        $data = json_decode($openAiResponse, true);


        $jobMatched = JobMatch::create([
            'user_id' => auth()->id(),
            'position_name' => $data['job']['position_name']??null,
            'company_name' => $data['job']['company_name']??null,
            'deadline' => $data['job']['deadline']?? null,
            'location' => $data['job']['location']??null,
            'employment_type' => $data['job']['employment_type']??null,
            'experience_level' => $data['job']['experience_level']??null,
        ]);


         RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Job matched',
            'type' => 'job matching',
        ]);


        return $this->success($data,'Job Matched Successfully',200);



    }


    public function applyChanges(Request $request){
        $validator = Validator::make($request->all(), [
            'html' => 'required|string',
            'resume_data' => 'required',
            'suggestion_title' => 'required|string',
            'suggestion' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first()
            ], 422);
        }

        // Ensure large execution time is allowed
        ini_set('max_execution_time', 120); // 2 minutes
        set_time_limit(180);

        $html = $request->html;
        $resume_data = is_array($request->resume_data)
            ? json_encode($request->resume_data, JSON_PRETTY_PRINT)
            : $request->resume_data;

        $suggestion_title = $request->suggestion_title;
        $suggestion = $request->suggestion;

        $systemPrompt = <<<EOT
        You are a resume modifier.

        Instructions:
        - You will be provided with an HTML resume template in text format.
        - You will also receive resume data in JSON object format.
        - Your task is to fill the resume template with the provided JSON data.
        - If the suggestion relates to an existing section, add it to the existing data.
        - If the suggestion introduces a new section, create that section by following the HTML structure of the template.
        - After filling the resume template, return the completed template in JSON format as:
        {
            "html": "Here will be the HTML resume with the filled data"
        }
        EOT;

        $userPrompt = <<<EOT
        Resume Template: $html
        Resume Data: $resume_data
        Suggestion Title: $suggestion_title
        Suggestion: $suggestion
        EOT;

        try {
            // Call your service
            $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt, 120); // pass timeout

            $data = json_decode($openAiResponse, true);

            RecentActivity::create([
                'user_id' => auth()->id(),
                'title' => 'Resume modified',
                'type' => 'modify resume',
            ]);

           return $this->success($data, 'Resume modified successfully', 200);
        } catch (\Exception $e) {
            return $this->error([
                'status' => 'failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function applyChangesApp(Request $request,$id){
        $validator = Validator::make($request->all(), [
            // 'html' => 'required|string',
            'resume_data' => 'required',
            'suggestion_title' => 'required|string',
            'suggestion' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first()
            ], 422);
        }

        $resumeTemplate  = ResumeTemplate::findOrFail($id);

        // Ensure large execution time is allowed
        ini_set('max_execution_time', 120); // 2 minutes
        set_time_limit(180);

        $html = $resumeTemplate->html;
        $resume_data = is_array($request->resume_data)
            ? json_encode($request->resume_data, JSON_PRETTY_PRINT)
            : $request->resume_data;

        $suggestion_title = $request->suggestion_title;
        $suggestion = $request->suggestion;

        $systemPrompt = <<<EOT
        You are a resume modifier.

        Instructions:
        - You will be provided with an HTML resume template in text format.
        - You will also receive resume data in JSON object format.
        - Your task is to fill the resume template with the provided JSON data.
        - If the suggestion relates to an existing section, add it to the existing data.
        - If the suggestion introduces a new section, create that section by following the HTML structure of the template.
        - After filling the resume template, return the completed template in JSON format as:
        {
            "html": "Here will be the HTML resume with the filled data"
        }
        EOT;

        $userPrompt = <<<EOT
                Resume Template: $html
                Resume Data: $resume_data
                Suggestion Title: $suggestion_title
                Suggestion: $suggestion
                EOT;

        // try {
            // Call your service
            $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt, 120); // pass timeout

            $data = json_decode($openAiResponse, true);

            RecentActivity::create([
                'user_id' => auth()->id(),
                'title' => 'Resume modified',
                'type' => 'modify resume',
            ]);


            $html = $data['html'];
            // return $html;
            $fileName = 'resume' . time() . '.pdf';
        // Decode HTML entities if needed
        $html = html_entity_decode($html);

        // Remove literal backslash-n and backslash-t characters
        $html = str_replace(['\\n', '\\t', '\\r'], '', $html);

        // Optional: remove multiple spaces
        $html = preg_replace('/\s+/', ' ', $html);
        $html = str_replace('\\"', '"', $html);
        // return $html;

          // return $html;
        if(config('services.app_env') == 'local'){
            Browsershot::html(view('resume', compact('html'))->render())
            ->format('A4')
            ->showBackground() // 👈 add this line
            ->save(storage_path('app/public/resume/' . $fileName));
        }else{
            Browsershot::html(view('resume', compact('html'))->render())
                    ->setNodeBinary(config('services.node'))
                    ->setNpmBinary(config('services.npm'))
                    ->showBackground() // 👈 add this line
                    ->format('A4')
                    ->save(storage_path('app/public/resume/' . $fileName));
        }
             $document = Document::create([
            'user_id' => auth()->id(),
                'document_file' => 'storage/resume/' . $fileName,
                'document_type' => 'resume',
                'file_type' => 'pdf',
                'title' => 'Generated Resume ',
                'status' => 'completed',
            ]);

            return $this->success(['pdf' => $document->document_file], 'Resume modified successfully', 200);
        //    return $this->success(['pdf' => 'storage/resume/' . $fileName], 'Resume modified successfully', 200);
        // } catch (\Exception $e) {
        //     return $this->error([
        //         'status' => 'failed',
        //         'error' => $e->getMessage()
        //     ], 500);
        // }
    }


}
