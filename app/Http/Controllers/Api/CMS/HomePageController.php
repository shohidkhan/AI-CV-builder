<?php

namespace App\Http\Controllers\Api\CMS;

use App\Enum\Page;
use App\Enum\Section;
use App\Http\Controllers\Controller;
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

        if (!$heroSection) {
            return response()->json(['message' => 'Hero section not found'], 404);
        }

        $response = [
            'hero_section' => $heroSection,
        ];

        return $this->success($response, 'Home page content retrieved successfully', 200);
    }
}
