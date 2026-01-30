<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admin user
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Siswa 1
        Siswa::updateOrCreate(
            ['nis' => 12345678],
            [
                'nis' => 12345678,
                'nama' => 'Ahmad Siswa',
                'kelas' => 'XII RPL 1',
                'jurusan' => 'RPL',
            ]
        );

        // Siswa 2 - DKV
        Siswa::updateOrCreate(
            ['nis' => 11111111],
            [
                'nis' => 11111111,
                'nama' => 'Cici Siswa',
                'kelas' => 'XII DKV 1',
                'jurusan' => 'DKV',
            ]
        );

        // Siswa 3 - TKR
        Siswa::updateOrCreate(
            ['nis' => 22222222],
            [
                'nis' => 22222222,
                'nama' => 'Dedi Siswa',
                'kelas' => 'XII TKR 1',
                'jurusan' => 'TKR',
            ]
        );

        // Siswa 4 - TSM
        Siswa::updateOrCreate(
            ['nis' => 33333333],
            [
                'nis' => 33333333,
                'nama' => 'Eka Siswa',
                'kelas' => 'XII TSM 1',
                'jurusan' => 'TSM',
            ]
        );

        // Siswa 5 - APT
        Siswa::updateOrCreate(
            ['nis' => 44444444],
            [
                'nis' => 44444444,
                'nama' => 'Fani Siswa',
                'kelas' => 'XII APT 1',
                'jurusan' => 'APT',
            ]
        );

        // Siswa 6 - APTH
        Siswa::updateOrCreate(
            ['nis' => 55555555],
            [
                'nis' => 55555555,
                'nama' => 'Gina Siswa',
                'kelas' => 'XII APTH 1',
                'jurusan' => 'APTH',
            ]
        );

        // Siswa 7 - TKJ
        Siswa::updateOrCreate(
            ['nis' => 66666666],
            [
                'nis' => 66666666,
                'nama' => 'Hani Siswa',
                'kelas' => 'XII TKJ 1',
                'jurusan' => 'TKJ',
            ]
        );

        // Create sample kategoris
        Kategori::updateOrCreate(
            ['ket_kategori' => 'Sarana'],
            ['ket_kategori' => 'Sarana']
        );
        Kategori::updateOrCreate(
            ['ket_kategori' => 'Prasarana'],
            ['ket_kategori' => 'Prasarana']
        );
        Kategori::updateOrCreate(
            ['ket_kategori' => 'Kurikulum'],
            ['ket_kategori' => 'Kurikulum']
        );
        Kategori::updateOrCreate(
            ['ket_kategori' => 'Kegiatan'],
            ['ket_kategori' => 'Kegiatan']
        );
        Kategori::updateOrCreate(
            ['ket_kategori' => 'Lainnya'],
            ['ket_kategori' => 'Lainnya']
        );
    }
}