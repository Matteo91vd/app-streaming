<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\CleanupOrphanPayment;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::call(function () {
    (new CleanupOrphanPayment)->handle();
})->dailyAt('05:00')->timezone('Europe/Rome')->name('cleanup-orphan-payments')->withoutOverlapping();

// lancia il job per pulire i pagamenti orfani tutti i giorni alle 5.00
// NOTA -- lancio automatico senza worker
