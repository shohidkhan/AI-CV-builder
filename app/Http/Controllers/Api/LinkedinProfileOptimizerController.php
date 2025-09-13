<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Count;
use App\Models\Document;
use App\Models\JobMatch;
use App\Models\RecentActivity;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
            use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class LinkedinProfileOptimizerController extends Controller
{
    use ApiResponse;
    protected $openAiService;
    public function __construct(OpenAiService $openAiService){
        $this->openAiService = $openAiService;
    }


    public function linkedinProfileOptimizer(Request $request){
        $validator = Validator::make($request->all(), [
            'profile_summary' => 'required|string',
        ]);
        // dd($request->all());

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $userId  = auth()->user()->id;

        $user = User::with('subscription')->find($userId);

        $linkedInCount  = Count::where('user_id', $user->id)->first();
        //     // return "Deadline is more than 7 days";
        if($user->is_trial == null && $user->is_subscribed == null){
            return $this->error([], 'Please purchase our plan to continue', 404);
        }


        if($user->is_subscribed == null  && $linkedInCount->linkedin_count == 3 && $user->is_trial == true){
            return $this->error([],'Please upgrade your plan to continue', 404);
        }

        $systemPrompt = "
        - You are a LinkedIn profile optimizer.
        - Your task is to optimize a LinkedIn profile summary for clarity, professionalism, and impact.
        - Provide me with the optimized LinkedIn profile summary.
        - Please keep the optimized in a variable called optimized_profile_summary show in JSON format.
        - At the end, also provide the total number of improvements made in JSON format, for example: {\"total_improvements\": 5}, do not provide explanation of improvements.
        ";

        $response = $this->openAiService->openAiRequest($systemPrompt, $request->profile_summary);

        // return $response;
        // return json_decode($response, true);
        $optimized_profile_summary = json_decode($response, true);


        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Linkedin Profile Optimized',
            'type' => 'profile summary',
        ]);

        if($user->is_trial == true){
            $linkedInCount->linkedin_count = $linkedInCount->linkedin_count + 1;
            $linkedInCount->save();
        }

        if($user->is_notification == true){
            // return 'notification active';
            $title =  "Optimized LinkedIn profile at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have optimized your LinkedIn profile at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        // return $optimized_profile_summary;
        return $this->success($optimized_profile_summary, 'LinkedIn profile optimized successfully', 200);

    }

    public function downloadLinkedinProfileSummary(Request $request){
        $validator = Validator::make($request->all(), [
            'profile_summary' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }


        // return $request->profile_summary;

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // ✅ Normalize line breaks (handle "\n", "\\n", Windows \r\n)
        $content = str_replace(["\\n", "\r\n", "\r"], "\n", $request->profile_summary);
        $lines   = explode("\n", $content);

        foreach ($lines as $line) {
            $cleanLine = htmlspecialchars(trim($line), ENT_QUOTES | ENT_XML1, 'UTF-8');
            if ($cleanLine === '') {
                $section->addTextBreak();
            } else {
                $section->addText($cleanLine, ['name' => 'Arial', 'size' => 12]);
            }
        }


        // ✅ File name and path
        $fileName = 'linkedin_profile_summary' . time() . '.docx'; // always .docx
        $relativePath = "storage/cover_letters/{$fileName}";
        $fullPath = storage_path("app/public/cover_letters/{$fileName}");

        // ✅ Ensure directory exists
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }

        // ✅ Clear any previous output (important!)
        if (ob_get_length()) {
            ob_clean();
        }

        // ✅ Create and save DOCX
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($fullPath);

        // (Optional) validate file after save
        try {
            $check = IOFactory::load($fullPath);
            // file is valid
        } catch (\Exception $e) {
            dd("Generated file is corrupt: " . $e->getMessage());
        }

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Downloaded a linkedin profile summary',
            'type' => 'profile summary',
            'document_file' => $relativePath,
        ]);

        $user  = auth()->user();
         if($user->is_notification == true){
            // return 'notification active';
            $title  = "Downloaded a optimized linkedin profile at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have downloaded and optimized your LinkedIn profile at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        // return ['path' => $relativePath];

        return response()->download($relativePath);
    }
    public function saveLinkedinProfileSummary(Request $request){
        $validator = Validator::make($request->all(), [
            'profile_summary' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }


        // return $request->profile_summary;

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        // ✅ Normalize line breaks (handle "\n", "\\n", Windows \r\n)
        $content = str_replace(["\\n", "\r\n", "\r"], "\n", $request->profile_summary);
        $lines   = explode("\n", $content);

        foreach ($lines as $line) {
            $cleanLine = htmlspecialchars(trim($line), ENT_QUOTES | ENT_XML1, 'UTF-8');
            if ($cleanLine === '') {
                $section->addTextBreak();
            } else {
                $section->addText($cleanLine, ['name' => 'Arial', 'size' => 12]);
            }
        }


        // ✅ File name and path
        $fileName = 'linkedin_profile_summary' . time() . '.docx'; // always .docx
        $relativePath = "storage/cover_letters/{$fileName}";
        $fullPath = storage_path("app/public/cover_letters/{$fileName}");

        // ✅ Ensure directory exists
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }

        // ✅ Clear any previous output (important!)
        if (ob_get_length()) {
            ob_clean();
        }

        // ✅ Create and save DOCX
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($fullPath);

        // (Optional) validate file after save
        try {
            $check = IOFactory::load($fullPath);
            // file is valid
        } catch (\Exception $e) {
            dd("Generated file is corrupt: " . $e->getMessage());
        }

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Saved linkedin profile summary',
            'type' => 'profile summary',
            'document_file' => $relativePath,
        ]);

        $document = Document::create([
            'user_id' => auth()->id(),
            'document_file' => $relativePath,
            'document_type' => 'profile summary',
            'title' => 'Saved Linkedin profile summary',
            'file_type' => 'docx',
            'status' => 'completed',
        ]);


        // return ['path' => $relativePath];

        return $this->success($document->document_file,'Linkedin profile summary saved successfully',200);
    }
}
