<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily check for overdue invoices -> fires the invoice.overdue workflow.
Schedule::command('workflows:check-overdue')->dailyAt('06:00');
