<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$siswas = DB::table('siswas')->get();
foreach ($siswas as $siswa) {
    echo "NIS: {$siswa->nis}, Nama: {$siswa->nama}, Kelas: {$siswa->kelas}, Jurusan: {$siswa->jurusan}\n";
}
