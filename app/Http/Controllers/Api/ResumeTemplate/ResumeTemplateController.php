<?php

namespace App\Http\Controllers\Api\ResumeTemplate;

use App\Http\Controllers\Controller;
use App\Models\ResumeTemplate;
use App\Traits\ApiResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResumeTemplateController extends Controller
{
    use ApiResponse;


    public function generatePdf(Request $request,$id)
    {

        // dd($request->sections);
        // return $request;
        $data = ResumeTemplate::find($id);
        $html = $data->html_structure;


        if($request->name){
            $html = str_replace('{{name}}', $request->name, $html);
        }
        if($request->email){
            $html = str_replace('{{email}}', $request->email, $html);
        }
        if($request->age){
            $html = str_replace('{{age}}', $request->age, $html);
        }
        // return $request->sections;
        // // 3. Generate dynamic HTML for all sections
        $sectionsHtml = '';

        foreach ($request->sections as $section) {
            $sectionsHtml .= "<h2>" . e($section['title']) . "</h2><div>";

            foreach ($section['fields'] as $field) {
                // If $field is an array of objects (nested array)
                if (isset($field[0]) && is_array($field[0])) {
                    $sectionsHtml .= "<ul>";
                    foreach ($field as $option) {
                        $sectionsHtml .= "<li><strong>" . e($option['label']) . ":</strong> " . e($option['value']) . "</li>";
                    }
                    $sectionsHtml .= "</ul>";
                } else {
                    // Flat object { label, value }
                    $sectionsHtml .= "<strong>" . e($field['label']) . ":</strong> " . e($field['value']) ;
                }
            }

            $sectionsHtml .= "</div>";
        }
        // return $sectionsHtml;

        // 4. Replace {{sections}} placeholder in template
        $updateHtml = str_replace('{{sections}}', $sectionsHtml, $html);
        // return $updateHtml;
    // 5. Generate PDF

          $pdf = Pdf::loadHTML($updateHtml)->setPaper('A4', 'portrait');
          $fileName = 'resume'.time().'.pdf';

          Storage::disk('public')->put($fileName, $pdf->output());

        return $data;
    }
}
