<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tự động quét hợp đồng sắp hết hạn (còn <= 30 ngày) và hợp đồng quá hạn mỗi ngày
Schedule::command('contracts:mark-expiring')->dailyAt('00:05');
Schedule::command('contracts:mark-expired')->dailyAt('00:10');
