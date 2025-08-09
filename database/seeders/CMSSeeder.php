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
        CMS::create([
            'page' => Page::HOME,
            'section' => Section::HERO_SECTION,
            'title' => 'Empower Your Career Journey with AI',
            'sub_title' => 'As a busy parent, finding time for myself was hard. Now I feel supported daily without feeling overwhelmed.',
            'button_text' => 'Start for free',
            'button_link' => '/pricing',
            'background_image' => 'backend/DynamicImages/hero_image.png',
            'status' => 'active',
        ]);
    }
}
