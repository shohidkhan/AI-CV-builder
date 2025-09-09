<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('notifications')->insert([
            [
                'id' => (string) Str::uuid(),
                'type' => 'App\Notifications\ApplicationDeadlineNotification',
                'notifiable_type' => 'App\Models\User', // 'App\Models\JobApplicable'
                'notifiable_id' => 1,
                'data' => '{"title":"Application Deadline","message":"Your application deadline is 2025-09-11. Please submit your application by then."}',
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => (string) Str::uuid(),
                'type' => 'App\Notifications\ApplicationDeadlineNotification',
                'notifiable_type' => 'App\Models\User', // 'App\Models\JobApplicable'
                'notifiable_id' => 1,
                'data' => '{"title":"Application Deadline","message":"Your application deadline is 2025-09-11. Please submit your application by then."}',
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                 'id' => (string) Str::uuid(),
                'type' => 'App\Notifications\ApplicationDeadlineNotification',
                'notifiable_type' => 'App\Models\User', // 'App\Models\JobApplicable'
                'notifiable_id' => 1,
                'data' => '{"title":"Application Deadline","message":"Your application deadline is 2025-09-11. Please submit your application by then."}',
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                 'id' => (string) Str::uuid(),
                'type' => 'App\Notifications\ApplicationDeadlineNotification',
                'notifiable_type' => 'App\Models\User', // 'App\Models\JobApplicable'
                'notifiable_id' => 1,
                'data' => '{"title":"Application Deadline","message":"Your application deadline is 2025-09-11. Please submit your application by then."}',
                'read_at' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
