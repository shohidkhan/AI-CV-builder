<?php

namespace Database\Seeders;

use App\Models\FAQ;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FAQ::insert([
            [
                'question' => '1. How do I install Laravel on my local machine?',
                'answer' => 'You can install Laravel using Composer by running: composer create-project laravel/laravel project-name. Make sure you have PHP, Composer, and a web server like Apache or Nginx set up properly before installation.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '2. How can I configure environment variables in Laravel?',
                'answer' => 'Laravel uses a .env file in the root directory to manage environment-specific configuration such as database credentials, app URL, and API keys. You can access them using env() or the config() helper in your code.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '3. What is a service provider in Laravel?',
                'answer' => 'Service providers are the central place to configure and bind services into the Laravel service container. They are located in the app/Providers directory and are automatically loaded by Laravel on startup.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '4. How do I create a migration in Laravel?',
                'answer' => 'Use the artisan command: php artisan make:migration create_table_name. Then, define your schema inside the up() method. Run php artisan migrate to apply it to your database.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '5. How do I use Eloquent relationships?',
                'answer' => 'Eloquent provides methods like hasOne, hasMany, belongsTo, and belongsToMany to define relationships in your models. These relationships allow you to access related data easily using dynamic properties.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '6. What is middleware in Laravel?',
                'answer' => 'Middleware filters HTTP requests entering your application. For example, auth middleware ensures a user is authenticated before accessing a route. You can create middleware using php artisan make:middleware Name.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '7. How do I schedule tasks in Laravel?',
                'answer' => 'Laravel uses the task scheduler with cron to run Artisan commands on a schedule. You can define scheduled tasks in the app/Console/Kernel.php file using the schedule() method.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '8. How does Laravel handle validation?',
                'answer' => 'Laravel provides a powerful validation system using the validate() method, FormRequest classes, or custom rules. You can validate inputs in controllers or use rule-based form requests.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '9. How can I optimize my Laravel application for production?',
                'answer' => 'You should cache routes, config, and views using Artisan commands: route:cache, config:cache, and view:cache. Also enable OPCache, use queues, and consider a CDN for assets.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '10. How do I deploy a Laravel application?',
                'answer' => 'To deploy Laravel, upload your code to the server, configure your .env file, run composer install, php artisan migrate, and set correct permissions on storage and bootstrap/cache directories. Use queues, caching, and supervisor if needed.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '1. How do I install Laravel on my local machine?',
                'answer' => 'You can install Laravel using Composer by running: composer create-project laravel/laravel project-name. Make sure you have PHP, Composer, and a web server like Apache or Nginx set up properly before installation.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '2. How can I configure environment variables in Laravel?',
                'answer' => 'Laravel uses a .env file in the root directory to manage environment-specific configuration such as database credentials, app URL, and API keys. You can access them using env() or the config() helper in your code.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '3. What is a service provider in Laravel?',
                'answer' => 'Service providers are the central place to configure and bind services into the Laravel service container. They are located in the app/Providers directory and are automatically loaded by Laravel on startup.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '4. How do I create a migration in Laravel?',
                'answer' => 'Use the artisan command: php artisan make:migration create_table_name. Then, define your schema inside the up() method. Run php artisan migrate to apply it to your database.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '5. How do I use Eloquent relationships?',
                'answer' => 'Eloquent provides methods like hasOne, hasMany, belongsTo, and belongsToMany to define relationships in your models. These relationships allow you to access related data easily using dynamic properties.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '6. What is middleware in Laravel?',
                'answer' => 'Middleware filters HTTP requests entering your application. For example, auth middleware ensures a user is authenticated before accessing a route. You can create middleware using php artisan make:middleware Name.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '7. How do I schedule tasks in Laravel?',
                'answer' => 'Laravel uses the task scheduler with cron to run Artisan commands on a schedule. You can define scheduled tasks in the app/Console/Kernel.php file using the schedule() method.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '8. How does Laravel handle validation?',
                'answer' => 'Laravel provides a powerful validation system using the validate() method, FormRequest classes, or custom rules. You can validate inputs in controllers or use rule-based form requests.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '9. How can I optimize my Laravel application for production?',
                'answer' => 'You should cache routes, config, and views using Artisan commands: route:cache, config:cache, and view:cache. Also enable OPCache, use queues, and consider a CDN for assets.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => '10. How do I deploy a Laravel application?',
                'answer' => 'To deploy Laravel, upload your code to the server, configure your .env file, run composer install, php artisan migrate, and set correct permissions on storage and bootstrap/cache directories. Use queues, caching, and supervisor if needed.',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
