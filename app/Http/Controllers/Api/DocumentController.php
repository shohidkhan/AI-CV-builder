<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\RecentActivity;
use App\Traits\ApiResponse;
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
        $document->update(['status'=>'exported']);
        if(!$document){
            return $this->error([], 'Document not found.', 404);
        }

        RecentActivity::create([
                'user_id' => auth()->id(),
                'title' => 'Exported a document',
                'type' => 'document',
            ]);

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
        return $this->success([], 'Document deleted successfully', 200);
    }
}
