<?php

namespace App\Http\Controllers\Api\Resume;

use App\Http\Controllers\Controller;
use App\Models\ResumeTemplate;
use App\Traits\ApiResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ResumeCreateController extends Controller
{
    use ApiResponse;

    public function generatePdf(Request $request, int $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'job_title' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'email' => 'required|email|max:150',
            'website' => 'nullable|url|max:150',
            'phone' => 'nullable|string|max:50',

            'profile_summary' => 'required|string',

            'education' => 'required|array|min:1',
            'education.*.years' => 'required|string|max:50',
            'education.*.institution' => 'required|string|max:150',
            'education.*.degree' => 'required|string|max:150',
            'education.*.gpa' => 'nullable|string|max:10',

            'skills' => 'required|array',
            'skills.professional' => 'required|array|min:1',
            'skills.professional.*' => 'required|string|max:100',
            'skills.personal' => 'required|array|min:1',
            'skills.personal.*' => 'required|string|max:100',

            'employment' => 'required|array|min:1',
            'employment.*.years' => 'required|string|max:50',
            'employment.*.title' => 'required|string|max:150',
            'employment.*.description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $data = ResumeTemplate::find($id);
        $html = $data->html_structure;
        // return $html;

        $payload = $request->all();

        // 🔹 Map education
        foreach ($payload['education'] as $index => $edu) {
            $num = $index + 1;
            $html = str_replace("{{education_{$num}_years}}", $edu['years'], $html);
            $html = str_replace("{{education_{$num}_institution}}", $edu['institution'], $html);
            $html = str_replace("{{education_{$num}_degree}}", $edu['degree'], $html);
            $html = str_replace("{{education_{$num}_gpa}}", $edu['gpa'], $html);
        }

        // 🔹 Map employment
        foreach ($payload['employment'] as $index => $job) {
            $num = $index + 1;
            $html = str_replace("{{job_{$num}_years}}", $job['years'], $html);
            $html = str_replace("{{job_{$num}_title}}", $job['title'], $html);
            $html = str_replace("{{job_{$num}_description}}", $job['description'], $html);
        }

        // 🔹 Map skills (professional)
        foreach ($payload['skills']['professional'] as $index => $skill) {
            $num = $index + 1;
            $html = str_replace("{{skill_{$num}}}", $skill, $html);
        }

        // 🔹 Map skills (personal)
        foreach ($payload['skills']['personal'] as $index => $pskill) {
            $num = $index + 1;
            $html = str_replace("{{personal_skill_{$num}}}", $pskill, $html);
        }

        // 🔹 Replace simple fields
        $html = str_replace("{{name}}", $payload['name'], $html);
        $html = str_replace("{{job_title}}", $payload['job_title'], $html);
        $html = str_replace("{{address}}", $payload['address'], $html);
        $html = str_replace("{{email}}", $payload['email'], $html);
        $html = str_replace("{{website}}", $payload['website'], $html);
        $html = str_replace("{{phone}}", $payload['phone'], $html);
        $html = str_replace("{{profile_summary}}", $payload['profile_summary'], $html);

        // ✅ At this point, $html is fully dynamic
        return response($html); // for debugging
    }
    //  if ($request->name) {
    //         $html = str_replace('{{name}}', $request->name, $html);
    //     }
    //     if ($request->email) {
    //         $html = str_replace('{{email}}', $request->email, $html);
    //     }
    //     if ($request->age) {
    //         $html = str_replace('{{age}}', $request->age, $html);
    //     }
    //     // return $request->sections;
    //     // // 3. Generate dynamic HTML for all sections
    //     $sectionsHtml = '';

    //     foreach ($request->sections as $section) {
    //         $sectionsHtml .= "<h2>" . e($section['title']) . "</h2><div>";

    //         foreach ($section['fields'] as $field) {
    //             // If $field is an array of objects (nested array)
    //             if (isset($field[0]) && is_array($field[0])) {
    //                 $sectionsHtml .= "<ul>";
    //                 foreach ($field as $option) {
    //                     $sectionsHtml .= "<li><strong>" . e($option['label']) . ":</strong> " . e($option['value']) . "</li>";
    //                 }
    //                 $sectionsHtml .= "</ul>";
    //             } else {
    //                 // Flat object { label, value }
    //                 $sectionsHtml .= "<strong>" . e($field['label']) . ":</strong> " . e($field['value']);
    //             }
    //         }

    //         $sectionsHtml .= "</div>";
    //     }
    //     // return $sectionsHtml;

    //     // 4. Replace {{sections}} placeholder in template
    //     $updateHtml = str_replace('{{sections}}', $sectionsHtml, $html);
    //     // return $updateHtml;
    //     // 5. Generate PDF

    //     $pdf = Pdf::loadHTML($updateHtml)->setPaper('A4', 'portrait');
    //     $fileName = 'resume' . time() . '.pdf';

    //     Storage::disk('public')->put($fileName, $pdf->output());

    //     return $data;
}
