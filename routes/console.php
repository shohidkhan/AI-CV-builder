<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// run scheduler
Artisan::command('scheduler:run', function () {
    Artisan::call('schedule:run');
})->describe('Run the scheduled jobs');

Schedule::command('send:notification')->everyMinute();
