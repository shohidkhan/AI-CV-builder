<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Count;
use App\Models\RecentActivity;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
use App\Services\OpenAiService;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;

class InterviewPreparationAssistantController extends Controller{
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

        $userId  = auth()->user()->id;

        $user = User::with('subscription')->find($userId);


        if($user->is_trial == true && $user->is_subscribed == null){
            $interViewCount = Count::where('user_id', $user->id)->first();
        }


        if($user->is_trial == null && $user->is_subscribed == null){
            return $this->error([], 'Please purchase our plan to continue', 404);
        }

        if($user->is_subscribed == null && $user->is_trial == true && $interViewCount->interview_count == 2){
            return $this->error([], 'Please upgrade your plan to continue', 404);
        }

        if($user->is_subscribed == true  && $user->subscription->subscription_type == 'basic'){
            return $this->error([],'Please upgrade your plan to continue', 404);
        }

        $systemPrompt = "You are an interview preparation assistant. You will provide interview questions and answers based on the provided role. You will provide a list of common interview questions and answers that are relevant to the role.and provide the difficulty level of each question and category. give the response in JSON format with the following structure:  'questions': [{ 'question': 'Question text', 'answer': 'Answer text', 'difficulty': 'easy/medium/hard', 'category': 'technical/non-technical' }] }. so that i can show in accordion format.";


        $userPrompt = 'Role: ' . $request->role . "\n";
        $userPrompt .= "Generate a list of common interview questions and answers for the above role. The questions should be relevant to the role and the answers should be concise and informative.";

        $response = $this->openAiService->openAiRequest($systemPrompt, $userPrompt);
        // return $response['questions'] ??  $this->error([], 'Failed to generate interview preparation content. Please try again later.', 500);


        // return $response;

        RecentActivity::create([
            'user_id' => auth()->id(),
            'type' => 'interview preparation',
            'title' => 'Generated interview preparation for role: ' . $request->role,
        ]);
         // return $data;

            if($user->is_trial == true && $user->is_subscribed == null){
                $interViewCount->increment('interview_count',1);
            }



        if($user->is_notification == true){
            // return 'notification active';
            $title  =  "You have generated an interview preparation question";
            $user->notify(new NotificationAllTasks($title,"You have generated an interview preparation question based on $request->role role at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return $this->success(json_decode($response, true), 'Interview preparation generated successfully', 200);
    }


    public function aiInterviewer(Request $request){
        $validator =  validator::make($request->all(), [
            'user_input' => 'required|string',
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
        $chatSession =  ChatSession::where('user_id',$user->id)->first();

        if(!$chatSession){
            $chatSession = ChatSession::create([
                'user_id' => $user->id,
            ]);
        }

        $chatMessages = ChatMessage::where('chat_session_id', $chatSession->id)->get();

        // i want  only messages from bot and user
        $chatHistory = [];
        foreach($chatMessages as $message){
            if($message->sender == 'bot' || $message->sender == 'user'){
                $chatHistory[] = [
                    'role' => $message->sender == 'bot' ? 'assistant' : 'user',
                    'content' => $message->message,
                ];
            }
        }

        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'message' => $request->user_input,
            'sender' => 'user',
        ]);

            $systemPrompt = <<<EOT
            At first you have to check whether you have chat history or not.
            - here is the chat history:
            json
            { "messages":
            EOT;
                    $systemPrompt .= json_encode($chatHistory, JSON_PRETTY_PRINT);
                    $systemPrompt .= <<<EOT

            }

            - If you have chat history, then you have to use the chat history to answer the question.
            - If you don't have chat history, then you have to answer the question.

            You are an AI interviewer:

            - any user ask you any question that are out of job related questions then you have to tell  them you will discuss or ask job related questions that the user define the job role.

            - Once they tell you the role, do NOT ask again.
            - Then ask one interview question at a time about that job role.
            - After each answer, say if it is correct or not. If wrong, give the correct answer, then move to the next question.
            - Keep the interview interactive.
            - Do  not ask like first question  then second question then third question.
            - Do not  provide any special characters.
            EOT;


        $response = $this->openAiService->openAiRequest($systemPrompt, $request->user_input);
        // return $response['questions'] ??  $this->error([], 'Failed to generate interview preparation content. Please try again later.', 500);

        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'message' => $response,
            'sender' => 'bot',
        ]);
        return $this->success($response,  'Interview preparation generated successfully', 200);
    }

    public function chatHistory(Request $request){
        $user =  auth()->user();
        $chatSession =  ChatSession::where('user_id',$user->id)->first();

        if(!$chatSession){
            return $this->success([], 'No chat history found', 200);
        }

        $chatMessages = ChatMessage::where('chat_session_id', $chatSession->id)->get();

        return $this->success($chatMessages, 'Chat history retrieved successfully', 200);
    }
}
