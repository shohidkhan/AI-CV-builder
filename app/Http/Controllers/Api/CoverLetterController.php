<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Count;
use App\Models\Document;
use App\Models\RecentActivity;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Html;

class CoverLetterController extends Controller
{
    use ApiResponse;

    protected $openAiService;
    public function __construct(OpenAiService $openAiService){
        $this->openAiService = $openAiService;
    }

    public function generateCoverLetter(Request $request){
        $validator =  Validator::make($request->all(), [
            'job_title' => 'required|string',
            'company_name' => 'required|string',
            'job_description' => 'nullable|string',
            'position' => 'required|string',
            'skills' => 'required|string',
            'education' => 'required|string',
            'experience' => 'required|string',
            'length' => 'required|string',
            'tone' => 'required|string',
            'company_address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(),$validator->errors()->first(), 422);
        }


        $user  = User::with('subscriptions')->where('id', auth()->user()->id)->first();

        // return $user->subscriptions;

        $activeSubscription = $user->subscriptions()->where('status', 'active')->latest()->first();

        // return $activeSubscription;

        if(!$activeSubscription){
            return $this->error([], 'You have to Subscribe our plan to continue', 404);
        }

        if($activeSubscription->subscription_type == 'trial'){
            $coverLetterCount  = Count::where('user_id', $user->id)->first();
            if($coverLetterCount->cover_letter_count == 1){
                return $this->error([], 'You have reached the limit of 1 cover letter, please upgrade your plan', 404);
            }
        }

        $systemPrompt  = "You are a cover letter generator. I do not need to user email and address.You will generate a cover letter based on the provided information. The cover letter should be professional, concise, and tailored to the job description provided. Make it $request->length and More $request->tone.  Can you add today date at the top of the cover letter?";
        // dd(auth()->user()->name);
        $userPrompt  = 'My name is ' . auth()->user()->name. "\n" .
        "Job Title: " . $request->job_title . "\n" .
        "Company Name: " . $request->company_name . "\n" .
        "Job Description: " . $request->job_description . "\n" .
        "Position: " . $request->position . "\n" .
        "Skills: " . $request->skills . "\n" .
        "Education: " . $request->education . "\n" .
        "Experience: " . $request->experience . "\n".
        "Company Address: " . $request->company_address . "\n" .
        "today date: " . date('F j, Y') . "\n";

        $userPrompt .= "Generate a cover letter for the above job application. The cover letter should be professional, concise, and tailored to the job description provided.";
        $response  = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);

         RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Generated a Cover Letter',
            'type' => 'cover letter',
        ]);


        if($activeSubscription->subscription_type == 'trial'){
            $coverLetterCount->increment('cover_letter_count', 1);
        }


        if($user->is_notification == true){

            $title = "You have generated a cover letter at ".Carbon::now()->format('d-M-Y H:i:s A');
            // return 'notification active';
            $user->notify(new NotificationAllTasks($title,"You have generated a cover letter at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return $this->success(['content' => $response,'job_position' => $request->position], 'Cover letter generated successfully.',200);
    }

    public function savedCoverLetters(Request $request){
        $validator = Validator::make($request->all(), [
            'cover_letter' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // ✅ Normalize line breaks (handle "\n", "\\n", Windows \r\n)
        $content = str_replace(["\\n", "\r\n", "\r"], "\n", $request->cover_letter);
        $lines   = explode("\n", $content);

        foreach ($lines as $line) {
            if (trim($line) === '') {
                $section->addTextBreak();
            } else {
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 12]);
            }
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // ✅ Normalize line breaks (handle "\n", "\\n", Windows \r\n)
        $content = str_replace(["\\n", "\r\n", "\r"], "\n", $request->cover_letter);
        $lines   = explode("\n", $content);

        foreach ($lines as $line) {
            if (trim($line) === '') {
                $section->addTextBreak();
            } else {
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 12]);
            }
        }

        $fileName = 'cover_letter_' . time() . '.docx';
        $relativePath = "storage/cover_letters/{$fileName}"; // <-- This is what you want
        $fullPath = storage_path("app/public/cover_letters/{$fileName}"); // <-- actual file save

        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($fullPath);

        // Log in database using the relative path if you prefer
        Document::create([
            'user_id' => auth()->id(),
            'document_file' => $relativePath,
            'document_type' => 'cover letter',
            'title' => 'Saved Cover Letter',
            'file_type' => 'docx',
            'status' => 'completed',
        ]);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Saved Cover Letter',
            'type' => 'cover letter',
            'file_type' => 'docx',
            'document_file' => $relativePath,
        ]);
        $user = auth()->user();

        if($user->is_notification == true){
            // return 'notification active';
            $title = "You have saved a cover letter at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have saved a cover letter at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }


        return $this->success("storage/cover_letters/{$fileName}", 'Cover letter saved successfully!', 200);

    }

    public function downloadCoverLetter(Request $request){
        $validator = Validator::make($request->all(), [
            'cover_letter' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // ✅ Normalize line breaks (handle "\n", "\\n", Windows \r\n)
        $content = str_replace(["\\n", "\r\n", "\r"], "\n", $request->cover_letter);
        $lines   = explode("\n", $content);

        foreach ($lines as $line) {
            if (trim($line) === '') {
                $section->addTextBreak();
            } else {
                $section->addText(trim($line), ['name' => 'Arial', 'size' => 12]);
            }
        }

        $fileName = 'cover_letter_' . time() . '.docx';
        $relativePath = "storage/cover_letters/{$fileName}"; // <-- This is what you want
        $fullPath = storage_path("app/public/cover_letters/{$fileName}"); // <-- actual file save

        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($fullPath);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Exported a Cover Letter',
            'type' => 'cover letter',
            'document_file' => $relativePath,
        ]);

        $document = Document::create([
            'user_id' => auth()->id(),
            'document_file' => $relativePath,
            'document_type' => 'cover letter',
            'title' => 'Cover Letter',
            'file_type' => 'docx',
            'status' => 'completed',
        ]);
         $user = auth()->user();

        if($user->is_notification == true){
            // return 'notification active';
            $title =  "You have downloaded a cover letter at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have downloaded a cover letter at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }
        return response()->download($relativePath);
    }
}
