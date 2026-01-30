<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class SiswaBaruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Sample students for different majors
        $students = [
            [
                'username' => 'siswa_rpl',
                'name' => 'Siswa RPL',
                'email' => 'siswa_rpl@example.com',
                'nis' => '12346',
                'kelas' => '12',
                'jurusan' => 'RPL'
            ],
            [
                'username' => 'siswa_tkj',
                'name' => 'Siswa TKJ',
                'email' => 'siswa_tkj@example.com',
                'nis' => '12347',
                'kelas' => '12',
                'jurusan' => 'TKJ'
            ],
            [
                'username' => 'siswa_dkv',
                'name' => 'Siswa DKV',
                'email' => 'siswa_dkv@example.com',
                'nis' => '12348',
                'kelas' => '12',
                'jurusan' => 'DKV'
            ],
            [
                'username' => 'siswa_tkr',
                'name' => 'Siswa TKR',
                'email' => 'siswa_tkr@example.com',
                'nis' => '12349',
                'kelas' => '12',
                'jurusan' => 'TKR'
            ],
            [
                'username' => 'siswa_tsm',
                'name' => 'Siswa TSM',
                'email' => 'siswa_tsm@example.com',
                'nis' => '12350',
                'kelas' => '12',
                'jurusan' => 'TSM'
            ],
            [
                'username' => 'siswa_apt',
                'name' => 'Siswa APT',
                'email' => 'siswa_apt@example.com',
                'nis' => '12351',
                'kelas' => '12',
                'jurusan' => 'APT'
            ],
            [
                'username' => 'siswa_apth',
                'name' => 'Siswa APTH',
                'email' => 'siswa_apth@example.com',
                'nis' => '12352',
                'kelas' => '12',
                'jurusan' => 'APTH'
            ]
        ];

        foreach ($students as $studentData) {
            $user = User::updateOrCreate(
                ['username' => $studentData['username']],
                [
                    'name' => $studentData['name'],
                    'email' => $studentData['email'],
                    'password' => Hash::make('password'),
                    'role' => 'siswa'
                ]
            );

            Siswa::updateOrCreate(
                ['nis' => $studentData['nis']],
                [
                    'user_id' => $user->id,
                    'nama' => $studentData['name'],
                    'nis' => $studentData['nis'],
                    'kelas' => $studentData['kelas'],
                    'jurusan' => $studentData['jurusan']
                ]
            );
        }
    }
}
