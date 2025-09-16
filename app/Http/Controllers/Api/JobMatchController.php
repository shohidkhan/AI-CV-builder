<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Count;
use App\Models\Document;
use App\Models\JobMatch;
use App\Models\RecentActivity;
use App\Models\ResumeTemplate;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Smalot\PdfParser\Parser;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;
use Validator;

class JobMatchController extends Controller
{
    use ApiResponse;

    protected $openAiService;
    public function __construct()
    {
        $this->openAiService = new OpenAiService();
    }
    public function jobMatching(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_description' => 'required|string',
            'file' => 'required|mimes:pdf',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }


        $userId = auth()->user()->id;

        $user = User::with('subscription')->find($userId);

        if ($user->is_trial == true && $user->is_subscribed == null) {
            $jobMatchedCount = Count::where('user_id', $user->id)->first();
        }


        if ($user->is_trial == null && $user->is_subscribed == null) {
            return $this->error([], 'Please purchase our plan to continue', 404);
        }

        if ($user->is_subscribed == null && $user->is_trial == true && $jobMatchedCount->job_matcher_count == 3) {
            return $this->error([], 'Please upgrade your plan to continue', 404);
        }

        if ($user->is_subscribed == true && $user->subscription->subscription_type == 'basic') {
            return $this->error([], 'Please upgrade your plan to continue', 404);
        }



        if ($request->hasFile('file')) {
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


        ini_set('max_execution_time', 120); // 2 minutes
        set_time_limit(180);



        $systemPrompt = <<<EOT


            You are an expert resume optimizer and resume creator AND job matcher expert.


            Analyze the resume text and job description is given to you is that if the resume is not the actual resume then return resume_validity = false. same for job description if job description is not the actual job description then return job_validity = false. if both are valid then return resume_validity = true and job_validity = true


            I will provide you with:
            1. The user's current resume (PDF text content).
            2. A job description they want to apply for.
            2. Scan the user's current resume and determine which important sections or details are missing or could be enhanced to match the job description.
            3. Suggest the sections or improvements needed. Do not rewrite yet—only provide the list of recommended changes first


            - You will be provide job details in text format and resume in text format of the current user.
            - You have to scan the resume and job details and match the resume to the job details.
            - You have to match the resume to the job details  such skills, experience, education tone/culture matched and you have to give percentage of match. in the object format in json. "matched": { "skills": 80, "experience": 90, "education": 70, "tone": 90, "overall_matched":50 }. if does not match return 0 for each.

            - Now you have to provide details of the job such as position of the in position_name, company_name, deadline, location, employment_type, experience_level in the object format in json. if you do not get anything return null. "job": { "position_name": "Software Engineer", "company_name": "ABC Corp", "deadline": "2023-12-31", "location": "San Francisco, CA", "employment_type": "Full-time", "experience_level": "Mid-level" }

            - Now you have to provide suggestions of  improvement of resume in the object format in json the variable is improvement_suggestions. filed title and suggestions for each improvement.
            - Now you have to make a cover letter based on  job details in the object format in json the variable is content :"cover letter text".
            - From the resume of the current user you have to take everything in the object format in json  and give it to the user. data should in the resume_data.
            - You have to provide me full html structure with DOCTYPE and css style from the given file to you, so that i can modify the resume in json format in variable html.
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


            $resumeText     = $content;

            // Convert to proper UTF-8 and strip invalid bytes
            $jobDescription = mb_convert_encoding($request->job_description, 'UTF-8', 'UTF-8');
            $resumeText     = mb_convert_encoding($resumeText, 'UTF-8', 'UTF-8');

            // Optional: also remove hidden control characters
            $jobDescription = preg_replace('/[\x00-\x1F\x7F]/u', '', $jobDescription);
            $resumeText     = preg_replace('/[\x00-\x1F\x7F]/u', '', $resumeText);

        $userPrompt = <<<EOT
            Job Details: $request->job_description
            Resume: $resumeText
            Resume File :  $request->file('file')->getPathname()
            EOT;


        $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);

        $data = json_decode($openAiResponse, true);


        if($data['resume_validity'] == false && $data['job_validity'] == false){
            return $this->error([], 'Resume and job description are not valid', 404);
        }
        if($data['resume_validity'] == false){
            return $this->error([], 'Resume is not valid', 404);
        }
        if($data['job_validity'] == false){
            return $this->error([], 'Job description is not valid', 404);
        }
        // return $data;


        $jobMatched = JobMatch::create([
            'user_id' => auth()->id(),
            'position_name' => $data['job']['position_name'] ?? null,
            'company_name' => $data['job']['company_name'] ?? null,
            'deadline' => $data['job']['deadline'] ?? null,
            'location' => $data['job']['location'] ?? null,
            'employment_type' => $data['job']['employment_type'] ?? null,
            'experience_level' => $data['job']['experience_level'] ?? null,
        ]);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Job matched',
            'type' => 'job match',
        ]);
        // return $data;
        if ($data != null) {
            if ($user->is_trial == true && $user->is_subscribed == null) {
                $jobMatchedCount->increment('job_matcher_count', 1);
            }
        }


        if ($user->is_notification == true) {
            // return 'notification active';
            $title = "Matched a Job at " . Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have matched a job with your existing resume at " . Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return $this->success($data, 'Job Matched Successfully', 200);



    }


    public function applyChanges(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'html' => 'required|string',
            'resume_data' => 'required',
            'improvement_suggestions' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first()
            ], 422);
        }

        $suggestions = $request->improvement_suggestions;
        $suggestionsJson = json_encode($suggestions, JSON_PRETTY_PRINT);
        // return $suggestions;
        // Ensure large execution time is allowed
        ini_set('max_execution_time', 120); // 2 minutes
        set_time_limit(300);

        $html = $request->html;
        $resume_data = is_array($request->resume_data)
            ? json_encode($request->resume_data, JSON_PRETTY_PRINT)
            : $request->resume_data;

        // $suggestion_title = $request->suggestion_title;
        // $suggestion = $request->suggestion;

        $systemPrompt = <<<EOT
                You are a professional resume editor and formatter.

                Your task:
                - Fill the provided HTML resume template with the JSON resume data and suggestions.
                - Provide me the updated resume pdf file.
                - Maintain a clean, professional layout suitable for recruiters.

                Formatting guidelines:
                1. Length: Maximum 2 pages.
                2. Structure: Preserve the original template structure as much as possible.
                3. Font:
                - Body: 11–12pt, regular weight
                - Headings: 14–16pt, semi-bold
                4. Colors: Use only black text (#000000).
                5. Spacing: Maintain consistent line spacing, margins (1 inch), and padding.
                6. Layout: Avoid breaking lines or words improperly. Keep content neat and readable.
                7. Design: Minimalist, professional — avoid unnecessary graphics or decorations.

                Content rules:
                - Only incorporate approved changes from the suggestions.
                - If a suggestion modifies an existing section, update that section.
                - If a suggestion introduces a new section, create it following the template's HTML structure.
                - Ensure all data from the JSON resume is correctly reflected in the template.
                - Do not invent data not present in the JSON.


                Output format:
                - Return the completed HTML resume in **JSON format** exactly like this:
                {
                    "html": "Full HTML content of the resume with the filled data"
                    'pdf' : "here would be the pdf link",
                }
                - Do not include any explanations or extra text outside this JSON.

            EOT;


        $userPrompt = <<<EOT
            Resume Template: $html
            Resume Data: $resume_data
            Suggestions: $suggestionsJson
        EOT;

        try {
            // Call your service
            $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt, 120); // pass timeout

            // return $openAiResponse;

            $data = json_decode($openAiResponse, true);

            RecentActivity::create([
                'user_id' => auth()->id(),
                'title' => 'Resume modified',
                'type' => 'modify resume',
            ]);

            $user = auth()->user();

            if ($user->is_notification == true) {

                $title = "Modified your resume at " . Carbon::now()->format('d-M-Y H:i:s A');
                $user->notify(new NotificationAllTasks($title,"You have modified your resume at " . Carbon::now()->format('d-M-Y H:i:s A'), $user));
            }

            return $this->success($data, 'Resume modified successfully', 200);
        } catch (\Exception $e) {
            return $this->error([
                'status' => 'failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function applyChangesApp(Request $request, $id)
    {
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

        $resumeTemplate = ResumeTemplate::findOrFail($id);

        // Ensure large execution time is allowed
        ini_set('max_execution_time', 120); // 2 minutes
        set_time_limit(300);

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


        $openAiResponse = $this->openAiService->openAiRequest($systemPrompt, $userPrompt, 120); // pass timeout

        $data = json_decode($openAiResponse, true);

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
        if (config('services.app_env') == 'local') {
            Browsershot::html(view('resume', compact('html'))->render())
                ->format('A4')
                ->showBackground() // 👈 add this line
               ->padding(10, 0, 20, 0)
                ->save(storage_path('app/public/resume/' . $fileName));
        } else {
            Browsershot::html(view('resume', compact('html'))->render())
                ->setNodeBinary(config('services.node'))
                ->setNpmBinary(config('services.npm'))
                ->showBackground() // 👈 add this line
                ->padding(10, 0, 20, 0)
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


        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Resume modified',
            'type' => 'modify resume',
        ]);

        $user = auth()->user();
        if ($user->is_notification == true) {
            // return 'notification active';
            $title  =  "Modified your resume at " . Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have modified your resume at " . Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }


        return $this->success(['pdf' => $document->document_file], 'Resume modified successfully', 200);

    }


    public function applyChangesSave(Request $request){
        $validator = Validator::make($request->all(), [
            'html' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }



        $userId = auth()->user()->id;

        $user  = User::with('subscription')->where('id', $userId)->first();

        if($user->is_trial == null && $user->is_subscribed == null){
            return $this->error([], 'You have to Subscribe our plan to continue', 404);
        }

        $coverLetterCount  = Count::where('user_id', $user->id)->first();

        if(!$coverLetterCount && $user->is_trial){
            return $this->error([], 'You have to upgrade your plan to continue', 404);
        }

        if($user->is_trial && $coverLetterCount->job_matcher_count == 3 && $user->is_subscribed == null){
            return $this->error([], 'You have reached the limit of 1 resume, please upgrade your plan', 404);
        }


        $fileName =  time() . '.pdf';


        $html = $request->html;
        // Decode HTML entities if needed
        $html = html_entity_decode($html);

        // Remove literal backslash-n and backslash-t characters
        $html = str_replace(['\\n', '\\t', '\\r'], '', $html);

        // Optional: remove multiple spaces
        $html = preg_replace('/\s+/', ' ', $html);
        $html = str_replace('\\"', '"', $html);
        // return $html;
        if(config('services.app_env') == 'local'){
            Browsershot::html(view('resume', compact('html'))->render())
                ->showBackground() // 👈 add this line
                ->padding(10, 0, 20, 0)
                ->format('A4')
                ->save(storage_path('app/public/resume/' . $fileName));
        }else{
            Browsershot::html(view('resume', compact('html'))->render())
                    ->setNodeBinary(config('services.node'))
                    ->setNpmBinary(config('services.npm'))
                    ->showBackground() // 👈 add this line
                    ->padding(10, 0, 20, 0)
                    ->format('A4')
                    ->save(storage_path('app/public/resume/' . $fileName));
        }
        $document = Document::create([
            'user_id' => auth()->id(),
            'document_file' => 'storage/resume/' . $fileName,
            'document_type' => 'resume',
            'file_type' => 'pdf',
            'title' => 'Saved a Resume ',
            'status' => 'completed',
        ]);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Saved a Resume',
            'type' => 'resume',
            'document_file' => 'storage/resume/' . $fileName,
        ]);

        if($user->is_notification == true){
            // return 'notification active';
            $title  =  "You have saved a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have saved a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return $this->success($document->document_file, 'Resume saved successfully', 200);
    }
    public function applyChangesExportPdf(Request $request){

        // return $request->html;
        $validator = Validator::make($request->all(), [
            'html' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $fileName =  time() . '.pdf';

        $userId = auth()->user()->id;

        $user  = User::with('subscription')->where('id', $userId)->first();

        if($user->is_trial == null && $user->is_subscribed == null){
            return $this->error([], 'You have to Subscribe our plan to continue', 200);
        }

        $coverLetterCount  = Count::where('user_id', $user->id)->first();

        if(!$coverLetterCount && $user->is_trial){
            return $this->error([], 'You have to upgrade your plan to continue', 200);
        }

        if($user->is_trial && $coverLetterCount->job_matcher_count == 3 && $user->is_subscribed == null){
            return $this->error([], 'You have reached the limit of 1 resume, please upgrade your plan', 200);
        }

        $html = $request->html;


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
               ->padding(10, 0, 20, 0)

            ->showBackground() // 👈 add this line
            ->emulateMedia('screen')
            ->save(storage_path('app/public/resume/' . $fileName));
        }else{
            Browsershot::html(view('resume', compact('html'))->render())
                    ->setNodeBinary(config('services.node'))
                    ->setNpmBinary(config('services.npm'))
                    ->showBackground() // 👈 add this line
                    ->padding(10, 0, 20, 0)// add bigger margins to reserve space


                    ->format('A4')
                    ->save(storage_path('app/public/resume/' . $fileName));
        }
        // return $pdf;

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Downloaded a Resume ',
            'type' => 'resume',
            'document_file' => 'storage/resume/' . $fileName,
        ]);



        if($user->is_notification == true){
            // return 'notification active';
            $title =  "You have downloaded a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have downloaded a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }
        return response()->download( 'storage/resume/' . $fileName);
    }


}
