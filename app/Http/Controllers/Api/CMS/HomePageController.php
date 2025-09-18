<?php

namespace App\Http\Controllers\Api\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CMS;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    use ApiResponse;

    /**
     * Display the home page content.
     *
     * @return \Illuminate\Http\Response
     */
    public function homePage()
    {
        $heroSection = CMS::query()
            ->where('page', Page::HOME)
            ->where('section', Section::HERO_SECTION)
            ->select('id', 'page', 'section', 'title', 'sub_title', 'background_image', 'button_text', 'button_link')
            ->first();

        $coverLetter = CMS::query()
            ->where('page', Page::HOME)
            ->where('section', Section::COVER_LETTER)
            ->select('id', 'page', 'section', 'title', 'sub_title', 'background_image', 'button_text', 'button_link')
            ->first();
        $createResume = CMS::query()
            ->where('page', Page::HOME)
            ->where('section', Section::CREATE_RESUME)
            ->select('id', 'page', 'section', 'title', 'sub_title', 'background_image', 'button_text', 'button_link')
            ->first();
        $interview = CMS::query()
            ->where('page', Page::HOME)
            ->where('section', Section::INTERVIEW)
            ->select('id', 'page', 'section', 'title', 'sub_title', 'background_image', 'button_text', 'button_link')
            ->first();
        $jobMatch = CMS::query()
            ->where('page', Page::HOME)
            ->where('section', Section::JOB_MATCH)
            ->select('id', 'page', 'section', 'title', 'sub_title', 'background_image', 'button_text', 'button_link')
            ->first();
        $linkeDin = CMS::query()
            ->where('page', Page::HOME)
            ->where('section', Section::LINKEDIN_PROFILE)
            ->select('id', 'page', 'section', 'title', 'sub_title', 'background_image', 'button_text', 'button_link')
            ->first();

        $usefulLinks = Category::select('id', 'name')->get();

        $response = [
            'hero_section' => $heroSection,
            'cover_letter' => $coverLetter,
            'create_resume' => $createResume,
            'interview' => $interview,
            'job_match' => $jobMatch,
            'linkedin_profile' => $linkeDin,
            'useful_links' => $usefulLinks
        ];

        return $this->success($response, 'Home page content retrieved successfully', 200);
    }
}
