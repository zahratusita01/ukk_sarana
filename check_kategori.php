<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$kategoris = \App\Models\Kategori::all();
echo "Kategori yang ada:\n";
foreach($kategoris as $k) {
    echo "- ID: {$k->id_kategori}, Kategori: {$k->ket_kategori}\n";
}
