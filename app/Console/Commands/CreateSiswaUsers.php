<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateSiswaUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'siswa:create-users {--default-password=nis : Use nis as default password if username exists but no user account}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create User accounts for existing siswas that do not have a corresponding users record.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $siswas = Siswa::all();
        $created = 0;
        foreach ($siswas as $siswa) {
            // Determine username: prefer siswa.username, fallback to nis
            $username = $siswa->username ?: (string) $siswa->nis;

            $exists = User::where('username', $username)->exists();
            if ($exists) {
                $this->info("User already exists for username: {$username}");
                continue;
            }

            $password = $this->option('default-password') === 'nis' ? (string) $siswa->nis : (string) $siswa->nis;

            User::create([
                'username' => $username,
                'password' => Hash::make($password),
                'role' => 'siswa',
            ]);

            $created++;
            $this->info("Created user: {$username} (password: {$password})");
        }

        $this->info("Done. Created {$created} users.");

        return 0;
    }
}
