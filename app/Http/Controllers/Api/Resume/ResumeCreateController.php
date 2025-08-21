<?php

namespace App\Http\Controllers\Api\Resume;

use App\Http\Controllers\Controller;
use App\Models\ResumeTemplate;
use App\Traits\ApiResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Spatie\Browsershot\Browsershot;
use function Livewire\Volt\protect;

class ResumeCreateController extends Controller
{
    use ApiResponse;

    public function generatePdf(Request $request, int $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'professional_title' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'email' => 'required|email|max:150',
            'website' => 'nullable|url|max:150',
            'phone' => 'nullable|string|max:50',

            'career_objective' => 'required|string',

            'education' => 'required|array|min:1',
            'education.*.years' => 'required|string|max:50',
            'education.*.institution' => 'required|string|max:150',
            'education.*.degree' => 'required|string|max:150',
            'education.*.gpa' => 'nullable|string|max:10',

            'skills' => 'required|array',

            'experience' => 'required|array|min:1',
            'experience.*.years' => 'required|string|max:50',
            'experience.*.title' => 'required|string|max:150',
            'experience.*.description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $data = ResumeTemplate::find($id);

        // return $data->html_structure;
        $html = $data->html_structure;
        // return $html;

        $payload = $request->all();

//         $html = $this->renderSections($html,$payload);




// return response($html);


        $educationHtml = '';

        if (preg_match('/{{education_section}}(.*?){{\/education_section}}/s', $html, $matches)){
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
        if (preg_match('/{{employment_history_section}}(.*?){{\/employment_history_section}}/s', $html, $matches)){
        foreach ($payload['experience'] as $index => $job) {
            $block = $matches[1]; // extract whatever block is inside
                $block = str_replace("{{job_years}}", $job['years'], $block);
                $block = str_replace("{{job_title}}", $job['title'], $block);
                $block = str_replace("{{company_name}}", $job['company_name'], $block);

                $employment_historyHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $employment_historyHtml, $html);
        }

        // 🔹 Map skills (professional)

        $professionalSkillsHtml = '';
        if (preg_match('/{{skill_section}}(.*?){{\/skill_section}}/s', $html, $matches)){

            $blockTemplate = $matches[1]; // extract whatever block is inside
            foreach ($payload['skills'] as $index => $skill) {
                $block = $blockTemplate;

                $block = str_replace("{{skill}}", $skill, $block);

                $professionalSkillsHtml .= $block;
            }

            // replace the whole section
            $html = str_replace($matches[0], $professionalSkillsHtml, $html);
        }


            // 🔹 Replace simple fields
        $html = str_replace("{{name}}", $payload['name'], $html);
        $html = str_replace("{{professional_title}}", $payload['professional_title'], $html);
        $html = str_replace("{{address}}", $payload['address'], $html);
        $html = str_replace("{{email}}", $payload['email'], $html);
        $html = str_replace("{{website}}", $payload['website'], $html);
        $html = str_replace("{{portfolio}}", $payload['portfolio'], $html);
        $html = str_replace("{{facebook}}", $payload['facebook'], $html);
        $html = str_replace("{{twitter}}", $payload['twitter'], $html);
        $html = str_replace("{{linkedin}}", $payload['linkedin'], $html);
        $html = str_replace("{{instagram}}", $payload['instagram'], $html);
        $html = str_replace("{{phone_number}}", $payload['phone'], $html);
        $html = str_replace("{{career_objective}}", $payload['career_objective'], $html);
        // $pdf = \PDF::loadHTML($html);
       $fileName = 'resume' . time() . '.pdf';

        Browsershot::html(view('resume', compact('html'))->render())
        ->format('A3')
        ->save(storage_path('app/public/' . $fileName));
        storage_path('app/public/' . $fileName);
        // return response()->download(storage_path('app/public/' . $fileName));
        // ✅ At this point, $html is fully dynamic
        return response($html); // for debugging
    }



    // function renderSections($html, $payload) {
    //     if (preg_match_all('/{{(\w+)_section}}(.*?){{\/\1_section}}/s', $html, $matches, PREG_SET_ORDER)) {

    //         // return $matches;
    //         foreach ($matches as $match) {

    //             // return $match;
    //             $sectionName = $match[1];   // e.g. education, employment, skills
    //             // return $sectionName;
    //             $blockTemplate = $match[2]; // content inside section

    //             // return [$sectionName, $blockTemplate];

    //             $sectionData = $payload[$sectionName] ?? null;

    //             // return $sectionData;
    //             $sectionHtml = '';

    //             if (is_array($sectionData)) {
    //                 // Case 1: array of objects (education, employment, etc.)
    //                 if (isset($sectionData[0]) && is_array($sectionData[0])) {
    //                     foreach ($sectionData as $item) {
    //                         $block = $blockTemplate;
    //                         // return $block;
    //                         foreach ($item as $field => $value) {

    //                             $block = str_replace("{{{$sectionName}_$field}}", $value, $block);
    //                             // return $block;
    //                         }
    //                         $sectionHtml .= $block;

    //                         // return $sectionHtml;
    //                     }
    //                 }
    //                 // Case 2: associative array of arrays (skills)
    //                 else {
    //                     foreach ($sectionData as $subKey => $subItems) {
    //                         if (is_array($subItems)) {
    //                             foreach ($subItems as $val) {
    //                                 $sectionHtml .= str_replace("{{{$sectionName}_$subKey}}", $val, $blockTemplate);
    //                             }
    //                         } else {
    //                             $sectionHtml .= str_replace("{{{$sectionName}_$subKey}}", $subItems, $blockTemplate);
    //                         }
    //                     }
    //                 }
    //             }
    //             elseif (is_string($sectionData)) {
    //                 // Case 3: single string (profile_summary, name, etc.)
    //                 $sectionHtml = str_replace("{{{$sectionName}}}", $sectionData, $blockTemplate);
    //             }

    //             // Replace section in HTML
    //             $html = str_replace($match[0], $sectionHtml, $html);
    //         }
    //     }

    //     $html = str_replace("{{name}}", $payload['name'], $html);
    //     $html = str_replace("{{job_title}}", $payload['job_title'], $html);
    //     $html = str_replace("{{address}}", $payload['address'], $html);
    //     $html = str_replace("{{email}}", $payload['email'], $html);
    //     $html = str_replace("{{website}}", $payload['website'], $html);
    //     $html = str_replace("{{phone}}", $payload['phone'], $html);
    //     $html = str_replace("{{profile_summary}}", $payload['profile_summary'], $html);


    //     return $html;
    // }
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
