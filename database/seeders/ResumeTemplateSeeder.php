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
                                                            <p><strong>{{job_years}}</strong> — <strong>{{job_title}}</strong><br>
                                                            {{job_description}}</p>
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
                'template_thumbnail_image' => 'templates/thumbnails/classic.png',
                'template_full_image' => 'templates/full/classic.png',
                'html_structure' => '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional CV</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Add your custom CSS styles here */
        /* Reset and Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #f5f5f5;
    color: #333;
    line-height: 1.6;
    padding: 20px;
}

/* Main Container */
.cv-container {
    max-width: 1000px;
    margin: 0 auto;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    display: flex;
    overflow: hidden;
}

/* Column Styles */
.left-column {
    width: 35%;
    background-color: #f9f9f9;
    padding: 30px;
}

.right-column {
    width: 65%;
    padding: 30px;
}

/* Profile Section */
.profile-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 30px;
    text-align: center;
}

.profile-image {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: hidden;
    margin-bottom: 15px;
}

.profile-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-info h1 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 5px;
}

.profile-info h2 {
    font-size: 16px;
    font-weight: 500;
    color: #666;
}

/* Section Styles */
.section {
    margin-bottom: 30px;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 1px solid #eee;
}

/* Skills Section */
.skills-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.skill-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.skill-icon {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f0f0f0;
    border-radius: 50%;
}

.skill-icon i {
    font-size: 10px;
    color: #555;
}

.skill-name {
    font-size: 14px;
}

/* Social Media Section */
.social-handle {
    font-size: 14px;
    color: #666;
    margin-bottom: 15px;
}

.social-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.social-link {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: #333;
    font-size: 14px;
    transition: color 0.3s;
}

.social-link:hover {
    color: #0077b5;
}

.social-link i {
    width: 20px;
}

/* Contact Section */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.contact-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.contact-label {
    font-size: 13px;
    color: #666;
}

.contact-value {
    font-size: 14px;
    font-weight: 500;
}

/* About Section */
.about-content p {
    font-size: 14px;
    margin-bottom: 15px;
    color: #555;
}

/* Horizontal Sections */
.horizontal-sections {
    display: flex;
    gap: 30px;
    margin-bottom: 30px;
}

.section-half {
    flex: 1;
    margin-bottom: 0;
}

/* Timeline Styles (for Experience and Education) */
.timeline {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.timeline-item {
    position: relative;
}

.timeline-content {
    padding-left: 15px;
}

.timeline-content h4 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5px;
}

.job-company, .education-school {
    font-size: 14px;
    color: #555;
    margin-bottom: 3px;
}

.job-period, .education-period {
    font-size: 13px;
    color: #888;
}

/* Responsive Styles */
@media (max-width: 768px) {
    .cv-container {
        flex-direction: column;
    }

    .left-column, .right-column {
        width: 100%;
    }

    .profile-section {
        flex-direction: row;
        text-align: left;
        gap: 15px;
    }

    .profile-image {
        margin-bottom: 0;
    }

    .horizontal-sections {
        flex-direction: column;
        gap: 20px;
    }

    .section-half {
        margin-bottom: 20px;
    }
}

@media (max-width: 480px) {
    body {
        padding: 10px;
    }

    .cv-container {
        border-radius: 0;
        box-shadow: none;
    }

    .left-column, .right-column {
        padding: 20px;
    }

    .profile-section {
        flex-direction: column;
        text-align: center;
    }

    .profile-image {
        margin-bottom: 15px;
    }
}
    </style>
</head>
<body>
    <div class="cv-container">
        <!-- Left Column -->
        <div class="left-column">
            <!-- Profile Section -->
            <div class="profile-section">
                <div class="profile-image">
                    <img src="https://via.placeholder.com/150" alt="Profile Picture">
                </div>
                <div class="profile-info">
                    <h1>Hello, I am {{name}}.</h1>
                    <h2>{{professional_title}}</h2>
                </div>
            </div>

            <!-- Skills Section -->
            <div class="section">
                <h3 class="section-title">Skills</h3>
                <div class="skills-list">
                {{skill_section}}
                    <div class="skill-item">
                        <div class="skill-name">{{skill}}</div>
                    </div>
                {{/skill_section}}
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="section">
                <h3 class="section-title">Follow me</h3>
                <div class="social-links">
                    <a href="{{facebook}}" class="social-link"><i class="fab fa-facebook-f"></i> Facebook</a>
                    <a href="{{twitter}}" class="social-link"><i class="fab fa-twitter"></i> Twitter</a>
                    <a href="{{instagram}}" class="social-link"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="{{linkedin}}" class="social-link"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="section">
                <h3 class="section-title">Contact</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-label">Email</div>
                        <div class="contact-value">{{email}}</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-label">Phone Number</div>
                        <div class="contact-value">{{phone_number}}</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-label">Portfolio</div>
                        <a href="{{portfolio}}" class="contact-value">portfolio</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-column">
            <!-- About Me Section -->
            <div class="section">
                <h3 class="section-title">Career Objective</h3>
                <div class="about-content">
                    <p>{{career_objective}}</p>
                </div>
            </div>

            <!-- Experience and Education Row -->
            <div class="horizontal-sections">
                <!-- Experience Section -->
                <div class="section section-half">
                    <h3 class="section-title">Past experience</h3>
                    <div class="timeline">
                    {{employment_history_section}}
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <h4 class="job-title">{{job_title}}</h4>
                                <div class="job-company">{{company_name}}</div>
                                <div class="job-period">{{job_years}}</div>
                            </div>
                        </div>
                    {{/employment_history_section}}
                    </div>
                </div>

                <!-- Education Section -->
                <div class="section section-half">
                    <h3 class="section-title">Education</h3>
                    <div class="timeline">
                    {{education_section}}
                        <div class="timeline-item">
                            <div class="timeline-content">
                                <h4 class="education-degree">{{education_degree}}</h4>
                                <div class="education-school">{{education_institution}}</div>
                                <div class="education-period">{{education_years}}</div>
                                <div class="education-period">{{education_gpa}}</div>
                            </div>
                        </div>
                    {{/education_section}}
                    </div>
                </div>
            </div>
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
