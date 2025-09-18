<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersSeeder::class,
            SystemSettingSeeder::class,
            FaqSeeder::class,
            CMSSeeder::class,
            DynamicPageSeeder::class,
            SocialMediaSeeder::class,
            ResumeTemplateSeeder::class,
            JobRoleSeeder::class,
            NotificationSeeder::class,
            CategorySeeder::class,
            SubscriptionPlanSeeder::class,
        ]);
    }
}
