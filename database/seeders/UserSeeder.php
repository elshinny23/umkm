<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $cfg = config('shop.admin');

        // Admin: role diberikan eksplisit lewat kode (bukan mass assignment).
        $admin = User::firstOrNew(['email' => $cfg['email']]);
        $admin->name = $cfg['name'];
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at ??= now();

        if (! $admin->exists) {
            $admin->password = $cfg['password']; // otomatis di-hash oleh cast
        }

        $admin->save();

        // Akun pelanggan contoh untuk mencoba alur pemesanan (tidak dibuat di production).
        if (! app()->isProduction()) {
            $user = User::firstOrNew(['email' => 'user@nusaprint.test']);

            if (! $user->exists) {
                $user->name = 'Pelanggan Contoh';
                $user->phone = '081200000000';
                $user->address = 'Jl. Contoh Pelanggan No. 1';
                $user->password = 'User#12345';
                $user->email_verified_at = now();
                $user->save(); // role otomatis 'user' (default kolom)
            }
        }
    }
}
