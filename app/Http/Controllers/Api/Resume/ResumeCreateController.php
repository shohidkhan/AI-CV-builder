<?php

namespace App\Http\Controllers\Api\Resume;

use App\Http\Controllers\Controller;
use App\Models\Count;
use App\Models\Document;
use App\Models\RecentActivity;
use App\Models\ResumeTemplate;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
use App\Traits\ApiResponse;
// use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

class ResumeCreateController extends Controller{
    use ApiResponse;

    public function generatePdf(Request $request, int $id){
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:100',
            'professional_title' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:150',
            'website' => 'nullable|url|max:150',
            'phone' => 'nullable|string|max:50',

            'career_objective' => 'nullable|string',

            'education' => 'nullable|array|min:1',
            'education.*.years' => 'nullable|string|max:50',
            'education.*.institution' => 'nullable|string|max:150',
            'education.*.degree' => 'nullable|string|max:150',
            'education.*.gpa' => 'nullable|string|max:10',

            'skills' => 'nullable|array',

            'experience' => 'nullable|array|min:1',
            'experience.*.years' => 'nullable|string|max:50',
            'experience.*.title' => 'nullable|string|max:150',
            'experience.*.description' => 'nullable|string',
            'photo' => 'nullable',
        ]);

        // dd($request->photo);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $data = ResumeTemplate::find($id);

        if(!$data){
            return $this->error([], 'Resume template not found.', 404);
        }

        $html = $data->html_structure;

        $payload = $request->all();

        $educationHtml = '';
        $file = $request->file('photo');


        if($request->hasFile('photo')){
            $data = file_get_contents($file->getRealPath());
            $base64 = 'data:image/' . $file->getClientOriginalExtension() . ';base64,' . base64_encode($data);
        }

        $user  = User::find(auth()->user()->id);
        //   // ✅ Extract only the Base64 part
        //     if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
        //         $imageData = substr($imageData, strpos($imageData, ',') + 1);
        //         $type = strtolower($type[1]); // jpg, png, gif

        //         $imageData = base64_decode($imageData);
        //     } else {
        //         return response()->json(['error' => 'Invalid image format'], 422);
        //     }
        //     $base64Image = 'data:image/' . $type . ';base64,' . base64_encode($imageData);

        if (preg_match('/{{education_section}}(.*?){{\/education_section}}/s', $html, $matches)){
              $blockTemplate = $matches[1]; // extract whatever block is inside
            // 🔹 Map education
            foreach ($payload['education'] ?? [] as $index => $edu) {
                $block = $blockTemplate;

                $block = str_replace("{{education_years}}", $edu['years'] ?? '', $block);
                $block = str_replace("{{education_institution}}", $edu['institution'] ?? '', $block);
                $block = str_replace("{{education_degree}}", $edu['degree'] ?? '', $block);
                $block = str_replace("{{education_gpa}}", $edu['gpa'] ?? '', $block);

                $educationHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $educationHtml, $html);
        }


        $employment_historyHtml = '';
        if (preg_match('/{{employment_history_section}}(.*?){{\/employment_history_section}}/s', $html, $matches)){
        foreach ($payload['experience'] ?? [] as $index => $job) {
            $block = $matches[1]; // extract whatever block is inside
                $block = str_replace("{{job_years}}", $job['years']?? '', $block);
                $block = str_replace("{{job_title}}", $job['title'] ??  '', $block);
                $block = str_replace("{{company_name}}", $job['company_name'] ?? '', $block);

                $employment_historyHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $employment_historyHtml, $html);
        }

        // 🔹 Map skills (professional)

        $professionalSkillsHtml = '';
        if (preg_match('/{{skill_section}}(.*?){{\/skill_section}}/s', $html, $matches)){

            $blockTemplate = $matches[1]; // extract whatever block is inside
            foreach ($payload['skills'] ?? [] as $index => $skill) {
                $block = $blockTemplate;

                $block = str_replace("{{skill}}", $skill ?? '', $block);

                $professionalSkillsHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $professionalSkillsHtml, $html);
        }


            // 🔹 Replace simple fields
        $html = str_replace("{{name}}", $payload['name'] ?? '', $html);
        $html = str_replace("{{professional_title}}", $payload['professional_title']?? '', $html);
        $html = str_replace("{{address}}", $payload['address'] ?? '', $html);
        $html = str_replace("{{email}}", $payload['email'] ?? '', $html);
        $html = str_replace("{{website}}", $payload['website'] ?? '', $html);
        $html = str_replace("{{portfolio}}", $payload['portfolio'] ?? '' , $html);
        $html = str_replace("{{facebook}}", $payload['facebook'] ?? '', $html);
        $html = str_replace("{{twitter}}", $payload['twitter'] ?? '', $html);
        $html = str_replace("{{linkedin}}", $payload['linkedin'] ?? '', $html);
        $html = str_replace("{{instagram}}", $payload['instagram'] ?? '', $html);
        $html = str_replace("{{photo}}", $base64 ?? '', $html);
        $html = str_replace("{{phone_number}}", $payload['phone'] ?? '', $html);
        $html = str_replace("{{career_objective}}", $payload['career_objective'] ?? '', $html);
        // $pdf = \PDF::loadHTML($html);
        $fileName =  time() . '.pdf';
        // $path = storage_path("app/public/resume/{$fileName}");
        // $path = storage_path("app/public/resume/{$fileName}");
        // return $path;

        // $pdf =  Pdf::view('resume', compact('html'))
        //     ->format('a4')
        //     ->save(storage_path('app/public/resume/' . $fileName));

        if(config('services.app_env') == 'local'){
            Browsershot::html(view('resume', compact('html'))->render())
            ->format('A4')
            ->save(storage_path('app/public/resume/' . $fileName));
        }else{
            Browsershot::html(view('resume', compact('html'))->render())
                    ->setNodeBinary(config('services.node'))
                    ->setNpmBinary(config('services.npm'))
                    ->format('A4')
                    ->save(storage_path('app/public/resume/' . $fileName));
        }

    //    $document=Document::create([
    //         'user_id' => auth()->id(),
    //         'document_file' => 'storage/resume/' . $fileName,
    //         'document_type' => 'resume',
    //         'file_type' => 'pdf',
    //         'title' => 'Generated Resume ',
    //         'status' => 'completed',
    //     ]);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Generated Resume ',
            'type' => 'resume',
            'document_file' => 'storage/resume/' . $fileName,
        ]);

// return $user->is_notification;
        if($user->is_notification == true){
            // return 'notification active';
            $user->notify(new ApplicationDeadlineNotification("You have generated a resume at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        // return ["pdf" => $pdf];
        return $this->success(['html' => $html], 'Resume created successfully', 200);
    }
    public function generatePdfApp(Request $request,  $id){
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:100',
            'professional_title' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:150',
            'website' => 'nullable|url|max:150',
            'phone' => 'nullable|string|max:50',

            'career_objective' => 'nullable|string',

            'education' => 'nullable|array|min:1',
            'education.*.years' => 'nullable|string|max:50',
            'education.*.institution' => 'nullable|string|max:150',
            'education.*.degree' => 'nullable|string|max:150',
            'education.*.gpa' => 'nullable|string|max:10',

            'skills' => 'nullable|array',

            'experience' => 'nullable|array|min:1',
            'experience.*.years' => 'nullable|string|max:50',
            'experience.*.title' => 'nullable|string|max:150',
            'experience.*.description' => 'nullable|string',
            'photo' => 'nullable',
        ]);

        // dd($request->photo);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $data = ResumeTemplate::find($id);

        if (!$data) {
            return $this->error([], 'Resume template not found.', 404);
        }



        $userId = auth()->user()->id;

        $user  = User::with('subscription')->where('id', $userId)->first();

        if($user->is_trial == null && $user->is_subscribed == null){
            return $this->error([], 'You have to Subscribe our plan to continue', 404);
        }

        $coverLetterCount  = Count::where('user_id', $user->id)->first();

        if(!$coverLetterCount && $user->is_trial){
            return $this->error([], 'You have to Subscribe our plan to continue',   404);
        }

        if($user->is_trial && $coverLetterCount->resume_count == 1 && $user->is_subscribed == null){
            return $this->error([], 'You have reached the limit of 1 resume, please upgrade your plan', 404);
        }

        $html = $data->html_structure;

        $payload = $request->all();

        $educationHtml = '';
        $file = $request->file('photo');


        if($request->hasFile('photo')){
            $data = file_get_contents($file->getRealPath());
            $base64 = 'data:image/' . $file->getClientOriginalExtension() . ';base64,' . base64_encode($data);
        }




        if (preg_match('/{{education_section}}(.*?){{\/education_section}}/s', $html, $matches)){
              $blockTemplate = $matches[1]; // extract whatever block is inside
            // 🔹 Map education
            foreach ($payload['education'] ?? [] as $index => $edu) {
                $block = $blockTemplate;

                $block = str_replace("{{education_years}}", $edu['years'] ?? '', $block);
                $block = str_replace("{{education_institution}}", $edu['institution'] ?? '', $block);
                $block = str_replace("{{education_degree}}", $edu['degree'] ?? '', $block);
                $block = str_replace("{{education_gpa}}", $edu['gpa'] ?? '', $block);

                $educationHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $educationHtml, $html);
        }


        $employment_historyHtml = '';
        if (preg_match('/{{employment_history_section}}(.*?){{\/employment_history_section}}/s', $html, $matches)){
        foreach ($payload['experience'] ?? [] as $index => $job) {
            $block = $matches[1]; // extract whatever block is inside
                $block = str_replace("{{job_years}}", $job['years']?? '', $block);
                $block = str_replace("{{job_title}}", $job['title'] ??  '', $block);
                $block = str_replace("{{company_name}}", $job['company_name'] ?? '', $block);

                $employment_historyHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $employment_historyHtml, $html);
        }

        // 🔹 Map skills (professional)

        $professionalSkillsHtml = '';
        if (preg_match('/{{skill_section}}(.*?){{\/skill_section}}/s', $html, $matches)){

            $blockTemplate = $matches[1]; // extract whatever block is inside
            foreach ($payload['skills'] ?? [] as $index => $skill) {
                $block = $blockTemplate;

                $block = str_replace("{{skill}}", $skill ?? '', $block);

                $professionalSkillsHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $professionalSkillsHtml, $html);
        }


            // 🔹 Replace simple fields
        $html = str_replace("{{name}}", $payload['name'] ?? '', $html);
        $html = str_replace("{{professional_title}}", $payload['professional_title']?? '', $html);
        $html = str_replace("{{address}}", $payload['address'] ?? '', $html);
        $html = str_replace("{{email}}", $payload['email'] ?? '', $html);
        $html = str_replace("{{website}}", $payload['website'] ?? '', $html);
        $html = str_replace("{{portfolio}}", $payload['portfolio'] ?? '' , $html);
        $html = str_replace("{{facebook}}", $payload['facebook'] ?? '', $html);
        $html = str_replace("{{twitter}}", $payload['twitter'] ?? '', $html);
        $html = str_replace("{{linkedin}}", $payload['linkedin'] ?? '', $html);
        $html = str_replace("{{instagram}}", $payload['instagram'] ?? '', $html);
        $html = str_replace("{{photo}}", $base64 ?? '', $html);
        $html = str_replace("{{phone_number}}", $payload['phone'] ?? '', $html);
        $html = str_replace("{{career_objective}}", $payload['career_objective'] ?? '', $html);

        $fileName = 'resume' . time() . '.pdf';


        if(config('services.app_env') == 'local'){
            Browsershot::html(view('resume', compact('html'))->render())
            ->format('A4')
            ->save(storage_path('app/public/resume/' . $fileName));
        }else{
            Browsershot::html(view('resume', compact('html'))->render())
                    ->setNodeBinary(config('services.node'))
                    ->setNpmBinary(config('services.npm'))
                    ->format('A4')
                    ->save(storage_path('app/public/resume/' . $fileName));
        }

       $document = Document::create([
            'user_id' => auth()->id(),
            'document_file' => 'storage/resume/' . $fileName,
            'document_type' => 'resume',
            'file_type' => 'pdf',
            'title' => 'Generated Resume',
            'status' => 'completed',
        ]);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Generated Resume',
            'type' => 'resume',
            'document_file' => 'storage/resume/' . $fileName,
        ]);

        if($user->is_trial){
            $coverLetterCount->increment('resume_count', 1);
        }


        if($user->is_notification == true){
            // return 'notification active';
            $title  =  "Resume generated at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have generated a resume at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }


        // return ["pdf" => $pdf];
        return $this->success(['pdf' =>$document->document_file], 'Resume created successfully', 200);
    }



    public function saveResume(Request $request){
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

        if($user->is_trial && $coverLetterCount->resume_count == 1 && $user->is_subscribed == null){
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
            ->format('A4')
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
            'title' => 'Saved a Resume ',
            'status' => 'completed',
        ]);

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Saved a Resume',
            'type' => 'resume',
            'document_file' => 'storage/resume/' . $fileName,
        ]);

        // if($user->is_trial && $user->is_subscribed == null){
        //     $coverLetterCount->increment('resume_count', 1);
        // }

        if($user->is_notification == true){
            // return 'notification active';
            $title  =  "You have saved a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have saved a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return $this->success($document->document_file, 'Resume saved successfully', 200);
    }
    public function exportResumePdf(Request $request){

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

        if($user->is_trial && $coverLetterCount->resume_count == 1 && $user->is_subscribed == null){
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
            ->showBackground() // 👈 add this line
            ->emulateMedia('screen')
            ->save(storage_path('app/public/resume/' . $fileName));
        }else{
            Browsershot::html(view('resume', compact('html'))->render())
                    ->setNodeBinary(config('services.node'))
                    ->setNpmBinary(config('services.npm'))
                    ->showBackground() // 👈 add this line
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

        if($user->is_trial){
            $coverLetterCount->increment('resume_count', 1);
        }

        if($user->is_notification == true){
            // return 'notification active';
            $title =  "You have downloaded a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have downloaded a generated resume at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }
        return response()->download( 'storage/resume/' . $fileName);
    }
}
