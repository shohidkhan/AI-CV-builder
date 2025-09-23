<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Count;
use App\Models\Document;
use App\Models\RecentActivity;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    use ApiResponse;


    public function allDocuments(Request $request){
        $query  = Document::where('user_id',auth()->id());

        if($request->filled('document_type')){
            $query->where('document_type',$request->document_type);
        }
        if($request->filled('status')){
            $query->where('status',$request->status);
        }
        if($request->filled('search')){
            $query->where('title',"like", '%' . $request->search . '%');
        }



        $documents = $query->latest()->paginate(10);
        if($documents->isEmpty()){
            return $this->error([], 'No documents found.', 404);
        }
        return $this->success($documents, 'Documents retrieved successfully', 200);
    }
    public function allDocumentsApp(Request $request){
        $query  = Document::where('user_id',auth()->id());

        if($request->filled('document_type')){
            $query->where('document_type',$request->document_type);
        }
        if($request->filled('status')){
            $query->where('status',$request->status);
        }
        if($request->filled('search')){
            $query->where('title',"like", '%' . $request->search . '%');
        }



        $documents = $query->get();
        if($documents->isEmpty()){
            return $this->error([], 'No documents found.', 404);
        }
        return $this->success($documents, 'Documents retrieved successfully', 200);
    }


    public function exportDocument(Request $request,$id){
        $document =  Document::where('id',$id)->where('user_id',auth()->id())->first();
        if(!$document){
            return $this->error([], 'Document not found.', 404);
        }

        $user  = User::with('subscriptions')->where('id', auth()->id())->first();

        // if($user->is_trial == null && $user->is_subscribed == null){
        //     return $this->error([], 'You have to Subscribe our plan to continue', 404);
        // }

        // $coverLetterCount  = Count::where('user_id', $user->id)->first();

        // if(!$coverLetterCount && $user->is_trial){
        //     return $this->error([], 'You have to Subscribe our plan to continue', 404);
        // }

        // if($user->is_trial && $coverLetterCount->resume_count == 1 && $document->document_type == 'resume' && $user->is_subscribed == null){
        //     return $this->error([], 'You have reached the limit , please upgrade your plan', 404);
        // }
        // if($user->is_trial && $coverLetterCount->resume_count == 1 && $document->document_type == 'cover letter' && $user->is_subscribed == null){
        //     return $this->error([], 'You have reached the limit, please upgrade your plan', 404);
        // }

        $document->update(['status'=>'exported']);

        RecentActivity::create([
                'user_id' => auth()->id(),
                'title' => 'Exported a document',
                'type' => 'document',
            ]);

        // if($user->is_trial){
        //     $coverLetterCount->increment('resume_count', 1);
        // }

         $user = auth()->user();

        if($user->is_notification == true){
            // return 'notification active';
            $user->notify(new ApplicationDeadlineNotification("You have exported a $document->document_type document at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return response()->download($document->document_file);
    }



    public function viewDocument($id){
        $document =  Document::where('id',$id)->where('user_id',auth()->id())->first();
        if(!$document){
            return $this->error([], 'Document not found.', 404);
        }
        $document->update(['status'=>'viewed']);
        if(!$document){
            return $this->error([], 'Document not found.', 404);
        }
        return $this->success($document, 'Document retrieved successfully', 200);
    }


    public function deleteDocument(Request $request,$id){
        $document = Document::where('id',$id)->where('user_id',auth()->id())->first();
        if(!$document){
            return $this->error([], 'Document not found.', 404);
        }
        if(!$document){
            return $this->error([], 'Document not found.', 404);
        }
        $document->delete();


         $user = auth()->user();

        if($user->is_notification == true){
            // return 'notification active';
            $user->notify(new ApplicationDeadlineNotification("You have deleted a $document->document_type at ".Carbon::now()->format('d-M-Y H:i:s A'), $user));
        }

        return $this->success([], 'Document deleted successfully', 200);
    }
}
