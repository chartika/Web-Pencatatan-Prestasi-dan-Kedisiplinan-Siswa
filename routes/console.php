<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about-school', function () {
    $this->info('Sistem Informasi Kesiswaan — SDIT Utsman Bin Affan Surabaya');
})->purpose('Menampilkan identitas aplikasi.');
