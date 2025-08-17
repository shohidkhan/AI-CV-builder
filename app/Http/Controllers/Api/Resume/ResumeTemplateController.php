<?php

namespace App\Http\Controllers\Api\Resume;

use App\Http\Controllers\Controller;
use App\Models\ResumeTemplate;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ResumeTemplateController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showAllTemplates()
    {
        $templates = ResumeTemplate::where('status', 'active')->get();

        if ($templates->isEmpty()) {
            return $this->error([], 'No templates found', 404);
        }

        return $this->success($templates, 'Templates retrieved successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function single($id)
    {
        $template = ResumeTemplate::find($id);

        if (!$template) {
            return $this->error([], 'Template not found', 404);
        }

        return $this->success($template, 'Template retrieved successfully');
    }
}
