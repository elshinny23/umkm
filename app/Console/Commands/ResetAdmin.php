<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetAdmin extends Command
{
    protected $signature = 'admin:reset {email=admin@nusaprint.test} {password=Admin#12345}';

    protected $description = 'Buat akun admin, atau reset password-nya jika sudah ada';

    public function handle(): int
    {
        $user = User::firstOrNew(['email' => $this->argument('email')]);
        $user->name = $user->name ?: 'Administrator';
        $user->role = User::ROLE_ADMIN; // diberikan lewat kode, bukan mass assignment
        $user->email_verified_at ??= now();
        $user->password = $this->argument('password'); // di-hash otomatis oleh cast
        $user->save();

        $this->info('Admin siap: '.$user->email);

        return self::SUCCESS;
    }
}
