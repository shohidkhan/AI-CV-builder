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

        // return $data->html_structure;
        $html = $data->html_structure;
        // return $html;

        $payload = $request->all();


        $educationHtml = '';

        if (preg_match('/{{edu_section}}(.*?){{\/edu_section}}/s', $html, $matches)){
              $blockTemplate = $matches[1]; // extract whatever block is inside
            // 🔹 Map education
            foreach ($payload['education'] as $index => $edu) {
                $block = $blockTemplate;

                $block = str_replace("{{education_years}}", $edu['years'], $block);
                $block = str_replace("{{education_institution}}", $edu['institution'], $block);
                $block = str_replace("{{education_degree}}", $edu['degree'], $block);
                $block = str_replace("{{education_gpa}}", $edu['gpa'], $block);

                $educationHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $educationHtml, $html);
        }


        $employment_historyHtml = '';
        if (preg_match('/{{employment_history}}(.*?){{\/employment_history}}/s', $html, $matches)){
        foreach ($payload['employment'] as $index => $job) {
            $block = $matches[1]; // extract whatever block is inside
                $block = str_replace("{{job_years}}", $job['years'], $block);
                $block = str_replace("{{job_title}}", $job['title'], $block);
                $block = str_replace("{{job_description}}", $job['description'], $block);

                $employment_historyHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $employment_historyHtml, $html);
        }

        // 🔹 Map skills (professional)

        $professionalSkillsHtml = '';
        if (preg_match('/{{professional_skill}}(.*?){{\/professional_skill}}/s', $html, $matches)){

            $blockTemplate = $matches[1]; // extract whatever block is inside
            foreach ($payload['skills']['professional'] as $index => $skill) {
                $block = $blockTemplate;

                $block = str_replace("{{skill}}", $skill, $block);

                $professionalSkillsHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $professionalSkillsHtml, $html);
        }

        $personalSkillsHtml = '';
        if (preg_match('/{{personal_skills}}(.*?){{\/personal_skills}}/s', $html, $matches)){

            $blockTemplate = $matches[1]; // extract whatever block is inside
            foreach ($payload['skills']['personal'] as $index => $pskill) {
                $block = $blockTemplate;

                $block = str_replace("{{personal_skill}}", $pskill, $block);

                $personalSkillsHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $personalSkillsHtml, $html);
        }
            // 🔹 Replace simple fields
        $html = str_replace("{{name}}", $payload['name'], $html);
        $html = str_replace("{{job_title}}", $payload['job_title'], $html);
        $html = str_replace("{{address}}", $payload['address'], $html);
        $html = str_replace("{{email}}", $payload['email'], $html);
        $html = str_replace("{{website}}", $payload['website'], $html);
        $html = str_replace("{{phone}}", $payload['phone'], $html);
        $html = str_replace("{{profile_summary}}", $payload['profile_summary'], $html);
        $pdf = Pdf::loadHTML($html)->setPaper('A3', 'portrait');
        $fileName = 'resume' . time() . '.pdf';

        Storage::disk('public')->put($fileName, $pdf->output());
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
