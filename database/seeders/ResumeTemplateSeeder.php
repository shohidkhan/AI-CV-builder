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
                'template_thumbnail_image' => 'templates/thumbnails/modern.png',
                'template_full_image' => 'templates/full/modern.png',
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
                                                        <p style="margin: 0; font-size: 16px; color: #666;">{{job_title}}</p>
                                                    </div>
                                                    <div style="text-align: right; flex: 1;">
                                                        <p style="margin: 2px 0;">{{address}}</p>
                                                        <p style="margin: 2px 0;">{{email}}</p>
                                                        <p style="margin: 2px 0;">{{website}}</p>
                                                        <p style="margin: 2px 0;">{{phone}}</p>
                                                    </div>
                                                </div>

                                                <!-- Main Body -->
                                                <div style="display: flex; gap: 40px;">

                                                    <!-- Left Column -->
                                                    <div style="flex: 1;">
                                                        <h3>Profile</h3>
                                                        <p>{{profile_summary}}</p>

                                                        <h3>Education</h3>
                                                        <div>
                                                            <p><strong>{{education_1_years}}</strong> — {{education_1_institution}}<br>
                                                            {{education_1_degree}}, GPA: {{education_1_gpa}}</p>

                                                            <p><strong>{{education_2_years}}</strong> — {{education_2_institution}}<br>
                                                            {{education_2_degree}}, GPA: {{education_2_gpa}}</p>
                                                        </div>

                                                        <h3>Key Skills</h3>
                                                        <div style="display: flex; gap: 30px;">
                                                            <div>
                                                                <h4>Professional</h4>
                                                                <ul style="padding-left: 20px; margin: 0;">
                                                                    <li>{{skill_1}}</li>
                                                                    <li>{{skill_2}}</li>
                                                                    <li>{{skill_3}}</li>
                                                                    <li>{{skill_4}}</li>
                                                                    <li>{{skill_5}}</li>
                                                                    <li>{{skill_6}}</li>
                                                                </ul>
                                                            </div>
                                                            <div>
                                                                <h4>Personal</h4>
                                                                <ul style="padding-left: 20px; margin: 0;">
                                                                    <li>{{personal_skill_1}}</li>
                                                                    <li>{{personal_skill_2}}</li>
                                                                    <li>{{personal_skill_3}}</li>
                                                                    <li>{{personal_skill_4}}</li>
                                                                    <li>{{personal_skill_5}}</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Right Column -->
                                                    <div style="flex: 1;">
                                                        <h3>Employment</h3>

                                                        <p><strong>{{job_1_years}}</strong> — <strong>{{job_1_title}}</strong><br>
                                                        {{job_1_description}}</p>

                                                        <p><strong>{{job_2_years}}</strong> — <strong>{{job_2_title}}</strong><br>
                                                        {{job_2_description}}</p>

                                                        <p><strong>{{job_3_years}}</strong> — <strong>{{job_3_title}}</strong><br>
                                                        {{job_3_description}}</p>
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
                'template_thumbnail_image' => 'templates/thumbnails/classic.png',
                'template_full_image' => 'templates/full/classic.png',
                'html_structure' => '<!DOCTYPE html>
                                        <html lang="en">
                                        <head>
                                            <meta charset="UTF-8">
                                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                            <title>Document</title>
                                        </head>
                                        <body>
                                            <div class="resume-template" style="font-family: Arial, sans-serif; max-width: 1000px; margin: auto; border: 1px solid #ddd; display: flex;">

                                            <!-- Sidebar -->
                                            <div style="width: 30%; background: #f7f7f7; padding: 20px; border-right: 1px solid #ddd;">
                                                <h2 style="margin-bottom: 10px;">{{name}}</h2>
                                                <p style="color: #555; margin-bottom: 20px;">{{job_title}}</p>

                                                <h3>Contact</h3>
                                                <p style="margin: 5px 0;">{{address}}</p>
                                                <p style="margin: 5px 0;">{{email}}</p>
                                                <p style="margin: 5px 0;">{{website}}</p>
                                                <p style="margin: 5px 0;">{{phone}}</p>

                                                <h3>Skills</h3>
                                                <h4 style="margin-top: 10px;">Professional</h4>
                                                <ul style="padding-left: 20px; margin: 0;">
                                                    <li>{{skill_1}}</li>
                                                    <li>{{skill_2}}</li>
                                                    <li>{{skill_3}}</li>
                                                    <li>{{skill_4}}</li>
                                                    <li>{{skill_5}}</li>
                                                    <li>{{skill_6}}</li>
                                                </ul>

                                                <h4 style="margin-top: 10px;">Personal</h4>
                                                <ul style="padding-left: 20px; margin: 0;">
                                                    <li>{{personal_skill_1}}</li>
                                                    <li>{{personal_skill_2}}</li>
                                                    <li>{{personal_skill_3}}</li>
                                                    <li>{{personal_skill_4}}</li>
                                                    <li>{{personal_skill_5}}</li>
                                                </ul>
                                            </div>

                                            <!-- Main Content -->
                                            <div style="width: 70%; padding: 20px;">
                                                <h3>Profile</h3>
                                                <p>{{profile_summary}}</p>

                                                <h3>Education</h3>
                                                <div>
                                                    <p><strong>{{education_1_years}}</strong> — {{education_1_institution}}<br>
                                                    {{education_1_degree}}, GPA: {{education_1_gpa}}</p>

                                                    <p><strong>{{education_2_years}}</strong> — {{education_2_institution}}<br>
                                                    {{education_2_degree}}, GPA: {{education_2_gpa}}</p>
                                                </div>

                                                <h3>Employment</h3>
                                                <p><strong>{{job_1_years}}</strong> — <strong>{{job_1_title}}</strong><br>
                                                {{job_1_description}}</p>

                                                <p><strong>{{job_2_years}}</strong> — <strong>{{job_2_title}}</strong><br>
                                                {{job_2_description}}</p>

                                                <p><strong>{{job_3_years}}</strong> — <strong>{{job_3_title}}</strong><br>
                                                {{job_3_description}}</p>
                                            </div>
                                        </div>

                                        </body>
                                        </html>',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
