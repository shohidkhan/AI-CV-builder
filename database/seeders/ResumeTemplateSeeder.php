<?php

namespace Database\Seeders;

use App\Models\ResumeTemplate;
use Illuminate\Database\Seeder;

class ResumeTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ResumeTemplate::insert([
            [
                'template_name' => 'Modern Resume',
                'title' => 'Clean & Professional',
                'template_thumbnail_image' => 'backend/templates/thumbnails/thumb_2.jpg',
                'template_full_image' => 'backend/templates/full/full_2.jpg',
                'html_structure' => '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Resume</title>
    <style>
        /* Base Typography */
        body {
            font-family: "Arial", sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .resume-template {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px 40px;
            background: #fff;
        }

        h1 {
            font-size: 28px;
            margin: 0;
            letter-spacing: 0.5px;
            color: #111;
        }

        h2 {
            font-size: 20px;
            margin: 25px 0 10px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            color: #222;
        }

        h3 {
            font-size: 16px;
            margin: 20px 0 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #444;
        }

        p {
            margin: 4px 0;
        }

        ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Header */
        .resume-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .resume-header-left p {
            margin: 2px 0;
            color: #666;
            font-size: 15px;
        }

        .resume-header-right {
            text-align: right;
            font-size: 13px;
            color: #555;
        }

        /* Layout */
        .resume-body {
            display: flex;
            gap: 40px;
        }

        .resume-column {
            flex: 1;
        }

        /* Sections */
        .section p {
            margin-bottom: 10px;
        }

        .education-entry,
        .employment-entry {
            margin-bottom: 12px;
        }

        .education-entry strong,
        .employment-entry strong {
            color: #222;
        }

        /* Print Styles */
        @page {
            size: A4;
            margin: 20mm 15mm;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .resume-template {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }

            h1,
            h2,
            h3 {
                color: #000;
                /* ensure headings are sharp in print */
            }

            a {
                color: #000;
                text-decoration: none;
            }
        }
    </style>
</head>
<body>
    <div class="resume-template">

        <!-- Header -->
        <div class="resume-header">
            <div class="resume-header-left">
                <h1>{{name}}</h1>
                <p>{{professional_title}}</p>
            </div>
            <div class="resume-header-right">
                <p>{{address}}</p>
                <p>{{email}}</p>
                <p>{{website}}</p>
                <p>{{phone_number}}</p>
            </div>
        </div>

        <!-- Main Body -->
        <div class="resume-body">

            <!-- Left Column -->
            <div class="resume-column">
                <div class="section">
                    <h3>Profile</h3>
                    <p>{{career_objective}}</p>
                </div>

                <div class="section">
                    <h3>Education</h3>
                    {{education_section}}
                    <div class="education-entry">
                        <p><strong>{{education_years}}</strong> — {{education_institution}}</p>
                        <p>{{education_degree}}, GPA: {{education_gpa}}</p>
                    </div>
                    {{/education_section}}
                </div>


<div class="section">
                    <h3>Key Skills</h3>
                    <ul>
                        {{skill_section}}
                        <li>{{skill}}</li>
                        {{/skill_section}}
                    </ul>
                </div>
            </div>

            <!-- Right Column -->
            <div class="resume-column">
                <div class="section">
                    <h3>Employment</h3>
                    {{employment_history_section}}
                    <div class="employment-entry">
                        <p><strong>{{job_years}}</strong> — <strong>{{job_title}}</strong></p>
                        <p>{{job_description}}</p>
                    </div>
                    {{/employment_history_section}}
                </div>
            </div>

        </div>
    </div>
</body>
</html>',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'template_name' => 'Classic Resume',
                'title' => 'Traditional & Elegant',
                'template_thumbnail_image' => 'backend/templates/thumbnails/thumb_1.jpg',
                'template_full_image' => 'backend/templates/full/full_1.jpg',
                'html_structure' => '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Professional CV</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;min-height:100vh;">

  <div style="max-width:1000px;margin:0 auto;display:flex;min-height:100vh;">

    <!-- Left Column -->
    <div style="width:35%;background-color:#eeeeee;padding:30px;display:flex;flex-direction:column;">

      <!-- Profile Section -->
      <div style="display:flex;flex-direction:column;align-items:center;margin-bottom:30px;text-align:center;">
        <div style="width:120px;height:120px;border-radius:50%;overflow:hidden;margin-bottom:15px;">
          <img src="{{photo}}" alt="Profile Picture" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div>
          <h1 style="font-size:22px;font-weight:600;margin-bottom:5px;">Hello, I am {{name}}.</h1>
          <h2 style="font-size:16px;font-weight:500;color:#666;">{{professional_title}}</h2>
        </div>
      </div>

      <!-- Skills Section -->
      <div style="margin-bottom:30px;">
        <h3 style="font-size:18px;font-weight:600;margin-bottom:15px;padding-bottom:8px;border-bottom:1px solid #eee;">Skills</h3>
        <div style="display:flex;flex-direction:column;gap:12px;">
          {{skill_section}}
          <div style="display:flex;align-items:center;gap:10px;">
            <div style="font-size:14px;">{{skill}}</div>
          </div>
          {{/skill_section}}
        </div>
      </div>

      <!-- Social Media Section -->
      <div style="margin-bottom:30px;">
        <h3 style="font-size:18px;font-weight:600;margin-bottom:15px;padding-bottom:8px;border-bottom:1px solid #eee;">Follow me</h3>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <a href="{{facebook}}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#333;font-size:14px;"> <i class="fab fa-facebook-f"></i> Facebook</a>
          <a href="{{twitter}}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#333;font-size:14px;"> <i class="fab fa-twitter"></i> Twitter</a>
          <a href="{{instagram}}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#333;font-size:14px;"> <i class="fab fa-instagram"></i> Instagram</a>
          <a href="{{linkedin}}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#333;font-size:14px;"> <i class="fab fa-linkedin-in"></i> LinkedIn</a>
        </div>
      </div>

      <!-- Contact Section -->
      <div style="margin-bottom:30px;">
        <h3 style="font-size:18px;font-weight:600;margin-bottom:15px;padding-bottom:8px;border-bottom:1px solid #eee;">Contact</h3>
        <div style="display:flex;flex-direction:column;gap:15px;">
          <div style="display:flex;flex-direction:column;gap:3px;">
            <div style="font-size:13px;color:#666;">Email</div>
            <div style="font-size:14px;font-weight:500;">{{email}}</div>
          </div>
          <div style="display:flex;flex-direction:column;gap:3px;">
            <div style="font-size:13px;color:#666;">Phone Number</div>
            <div style="font-size:14px;font-weight:500;">{{phone_number}}</div>
          </div>
          <div style="display:flex;flex-direction:column;gap:3px;">
            <div style="font-size:13px;color:#666;">Portfolio</div>
            <a href="{{portfolio}}" style="font-size:14px;font-weight:500;">{{portfolio}}</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column -->
    <div style="width:65%;padding:30px;background-color:#ffffff;display:flex;flex-direction:column;">

      <!-- Career Objective -->
      <div style="margin-bottom:30px;">
        <h3 style="font-size:18px;font-weight:600;margin-bottom:15px;padding-bottom:8px;border-bottom:1px solid #eee;">Career Objective</h3>
        <p style="font-size:14px;margin-bottom:15px;color:#555;">{{career_objective}}</p>
      </div>

      <!-- Education -->
      <div style="margin-bottom:30px;">
        <h3 style="font-size:18px;font-weight:600;margin-bottom:15px;padding-bottom:8px;border-bottom:1px solid #eee;">Education</h3>
        <div style="display:flex;flex-direction:column;gap:25px;">
          {{education_section}}
          <div>
            <div style="padding-left:15px;">
              <h4 style="font-size:16px;font-weight:600;margin-bottom:5px;">{{education_degree}}</h4>
              <div style="font-size:14px;color:#555;margin-bottom:3px;">{{education_institution}}</div>
              <div style="font-size:13px;color:#888;">{{education_years}}</div>
              <div style="font-size:13px;color:#888;">{{education_gpa}}</div>
            </div>
          </div>
          {{/education_section}}
        </div>
      </div>

      <!-- Experience -->
      <div style="margin-bottom:30px;">
        <h3 style="font-size:18px;font-weight:600;margin-bottom:15px;padding-bottom:8px;border-bottom:1px solid #eee;">Past Experience</h3>
        <div style="display:flex;flex-direction:column;gap:25px;">
          {{employment_history_section}}
          <div>
            <div style="padding-left:15px;">
              <h4 style="font-size:16px;font-weight:600;margin-bottom:5px;">{{job_title}}</h4>
              <div style="font-size:14px;color:#555;margin-bottom:3px;">{{company_name}}</div>
              <div style="font-size:13px;color:#888;">{{job_years}}</div>
            </div>
          </div>
          {{/employment_history_section}}
        </div>
      </div>

    </div>
  </div>
</body>
</html>
',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
