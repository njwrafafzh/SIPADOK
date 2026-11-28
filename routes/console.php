<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Perintah Artisan
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Penjadwalan Penghapusan Otomatis Dokumen Kedaluwarsa
|--------------------------------------------------------------------------
|
| Dokumen yang melewati tanggal kedaluwarsa akan dihapus otomatis
| setiap hari pukul 00:05.
|
| Dokumen dengan expires_at bernilai NULL dianggap permanen
| dan tidak boleh ikut terhapus.
|
*/

Schedule::command('documents:delete-expired')
    ->dailyAt('00:05')
    ->withoutOverlapping();