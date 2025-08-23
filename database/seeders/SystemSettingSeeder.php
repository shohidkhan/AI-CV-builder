<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::insert([
            [
                'id'             => 1,
                'title'          => 'Job Minds',
                'email'          => 'support@gmail.com',
                'system_name'    => 'Laravel',
                'copyright_text' => '2025 Jobminds Limited, All rights reserved',
                'logo'           => "backend/logo.png",
                'favicon'        => "backend/logo.png",
                'description'    => 'As a busy parent, finding time for myself was hard. Now I feel supported daily without feeling overwhelmed.',
                'created_at'     => Carbon::now(),
            ],
        ]);
    }
}
