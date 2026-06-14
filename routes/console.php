<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about', function () {
    $this->comment('ERP Duplikat Kunci siap digunakan.');
})->purpose('Menampilkan info singkat aplikasi');
