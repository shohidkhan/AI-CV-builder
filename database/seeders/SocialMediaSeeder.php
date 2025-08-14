<?php

namespace Database\Seeders;

use App\Models\SocialMedia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocialMediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SocialMedia::insert([
            [
                'social_media' => 'Facebook',
                'link' => 'https://www.facebook.com/',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'social_media' => 'Twitter',
                'link' => 'https://twitter.com/',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'social_media' => 'Instagram',
                'link' => 'https://www.instagram.com/',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
