<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Draft;
use App\Models\RecentActivity;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DraftController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Draft::where('user_id', auth()->id());

        if($request->filled('difficulty_level')) {
            $query->where('difficulty_level', $request->difficulty_level);
        }
        if($request->filled('search')) {
            $query->where('job_title', "like", '%' . $request->search . '%');
        }

        $drafts = $query->get();


        if ($drafts->isEmpty()) {
            return $this->error([], 'No drafts found.', 404);
        }
        return $this->success($drafts, 'Drafts retrieved successfully', 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question' => 'required|string',
            'answer' => 'required|string',
            'job_title' => 'required|string',
            'difficulty_level' => 'required|string|in:easy,medium,hard',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $draft = new Draft();
        $draft->user_id = auth()->id();
        $draft->question = $request->question;
        $draft->answer = $request->answer;
        $draft->job_title = $request->job_title;
        $draft->difficulty_level = $request->difficulty_level;
        $draft->save();


        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Saved interview question into Draft for ' . $request->job_title,
            'type' => 'interview draft',
        ]);

        return $this->success($draft, 'Draft saved successfully', 201);
    }



    public function show($id){
        $draft = Draft::where('id', $id)->where('user_id', auth()->id())->first();
        if(!$draft){
            return $this->error([], 'Draft not found', 404);
        }
         $user = auth()->user();

        if($user->is_notification == true){
            // return 'notification active';
            $title = "You have saved a question into Draft at ".Carbon::now()->format('d-M-Y H:i:s A');
            $user->notify(new NotificationAllTasks($title,"You have saved a question into Draft at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }
        return $this->success($draft, 'Draft retrieved successfully', 200);
    }


    public function deleteDraft($id){
        $draft = Draft::where('id', $id)->where('user_id', auth()->id())->first();
        if(!$draft){
            return $this->error([], 'Draft not found', 404);
        }
        $draft->delete();

        RecentActivity::create([
            'user_id' => auth()->id(),
            'title' => 'Deleted interview question Draft',
            'type' => 'interview draft',
        ]);
        return $this->success([], 'Draft deleted successfully', 200);
    }
}
