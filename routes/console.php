<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\RefreshBrandMonthlySummaryJob;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Agenda a atualização da Materialized View a cada 15 minutos.
 */
Schedule::job(new RefreshBrandMonthlySummaryJob())->everyFifteenMinutes();
// Schedule::job(new RefreshBrandMonthlySummaryJob())->everyMinute();
