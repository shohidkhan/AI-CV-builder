<?php

namespace Database\Seeders;

use App\Models\JobRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $initialJobRoles = [
            "Web Developer",
            "SEO Expert",
            "Graphic Designer",
            "Content Writer",
            "Web Designer",
            "UI/UX Designer",
            "Software Quality Assurance (SQA)",
            "IT Expert",
            "Backend Developer",
            "Telesales Executive",
            "Business Analytics",
            "Senior Software Engineer",
            "Data Analytics",
            "Video Editor",
            ];

        foreach ($initialJobRoles as $role) {
            JobRole::create([
                'name' => $role,
            ]);
        }

    }
}
