<?php

namespace Database\Seeders;

use App\Enum\Page;
use App\Enum\Section;
use App\Models\CMS;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CMSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page' => Page::HOME,
                'section' => Section::HERO_SECTION,
                'title' => 'Empower Your Career Journey with AI',
                'sub_title' => 'As a busy parent, finding time for myself was hard. Now I feel supported daily without feeling overwhelmed.',
                'button_text' => 'Start for free',
                'button_link' => '/pricing',
                'background_image' => 'backend/hero_image.png',
                'status' => 'active',
            ],
            [
                'page' => Page::HOME,
                'section' => Section::CREATE_RESUME,
                'title' => 'Quickly create a job-ready resume with Job Minds!',
                'sub_title' => 'Use AI to make your resume ATS-friendly, boost your score, and add job-specific keywords in just a few clicks.',
                'button_text' => 'Create My Resume',
                'button_link' => '/pricing',
                'background_image' => 'backend/resume.jpg',
                'status' => 'active',
            ],
            [
                'page' => Page::HOME,
                'section' => Section::COVER_LETTER,
                'title' => 'Create Smart Cover Letters Instantly with AI',
                'sub_title' => 'Stop stressing over that blank page! Grab custom cover letters made just for your job apps in no time.',
                'button_text' => 'Create Letter',
                'button_link' => '/pricing',
                'background_image' => 'backend/cover.jpg',
                'status' => 'active',
            ],
            [
                'page' => Page::HOME,
                'section' => Section::INTERVIEW,
                'title' => 'Here are some fun questions you could throw out during a job interview.',
                'sub_title' => 'Quickly fill out applications with our AI tool, making sure your entries are spot on every time!',
                'button_text' => 'Ask your question.',
                'button_link' => '/pricing',
                'background_image' => 'backend/interview.jpg',
                'status' => 'active',
            ],
            [
                'page' => Page::HOME,
                'section' => Section::JOB_MATCH,
                'title' => 'AI That Matches You With the Right Job—In Seconds',
                'sub_title' => 'Check out job suggestions just for you, based on what you’re good at and what you love. No more boring job searches!',
                'button_text' => 'Analyze Job Fit',
                'button_link' => '/pricing',
                'background_image' => 'backend/job.jpg',
                'status' => 'active',
            ],
            [
                'page' => Page::HOME,
                'section' => Section::LINKEDIN_PROFILE,
                'title' => 'Your LinkedIn, Leveled Up by AI.',
                'sub_title' => 'Our AI builds tailored cover letters that highlight your strengths, align with job descriptions, and save you hours of writing.',
                'button_text' => 'Scan My LinkedIn Now',
                'button_link' => '/pricing',
                'background_image' => 'backend/linkedin.jpg',
                'status' => 'active',
            ],
            [
                'page' => Page::DASHBOARD_LOGIN,
                'section' => Section::LOGIN_SECTION_CONTENT,
                'title' => 'Welcome to Admin Dashboard',
                'sub_title' => 'Use your login credentials to access the dashboard',
                'button_text' => null,
                'button_link' => null,
                'background_image' => 'backend/DynamicImages/admin_login_image.png',
                'status' => 'active',
            ],
        ]);
    }
}
