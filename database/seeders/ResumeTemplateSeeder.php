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
                                                <meta charset="UTF-8">
                                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                                <title>Document</title>
                                            </head>
                                            <body>
                                                <div class="resume-template" style="font-family: Arial, sans-serif; max-width: 900px; margin: auto; padding: 20px; line-height: 1.6;">

                                                <!-- Header Section -->
                                                <div style="display: flex; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 20px;">
                                                    <div style="flex: 1;">
                                                        <h1 style="margin: 0; font-size: 28px;">{{name}}</h1>
                                                        <p style="margin: 0; font-size: 16px; color: #666;">{{professional_title}}</p>
                                                    </div>
                                                    <div style="text-align: right; flex: 1;">
                                                        <p style="margin: 2px 0;">{{address}}</p>
                                                        <p style="margin: 2px 0;">{{email}}</p>
                                                        <p style="margin: 2px 0;">{{website}}</p>
                                                        <p style="margin: 2px 0;">{{phone_number}}</p>
                                                    </div>
                                                </div>

                                                <!-- Main Body -->
                                                <div style="display: flex; gap: 40px;">

                                                    <!-- Left Column -->
                                                    <div style="flex: 1;">
                                                        <h3>Profile</h3>
                                                        <p>{{career_objective}}</p>

                                                        <h3>Education</h3>
                                                        <div>
                                                        {{education_section}}
                                                            <p><strong>{{education_years}}</strong> — {{education_institution}}<br>
                                                            {{education_degree}}, GPA: {{education_gpa}}</p>
                                                        {{/education_section}}
                                                        </div>

                                                        <h3>Key Skills</h3>
                                                        <div style="display: flex; gap: 30px;">
                                                            <div>
                                                                <ul style="padding-left: 20px; margin: 0;">
                                                                {{skill_section}}
                                                                    <li>{{skill}}</li>
                                                                {{/skill_section}}
                                                                </ul>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <!-- Right Column -->
                                                    <div style="flex: 1;">
                                                        <h3>Employment</h3>
                                                        {{employment_history_section}}
                                                            <p><strong>{{job_years}}</strong> — <strong>{{job_title}}</strong></p>
                                                        {{/employment_history_section}}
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
