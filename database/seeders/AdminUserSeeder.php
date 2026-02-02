<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Safety check: pastikan env tersedia
        if (!env('ADMIN_EMAIL') || !env('ADMIN_PASSWORD')) {
            $this->command->warn(
                'ADMIN_EMAIL atau ADMIN_PASSWORD belum diset di file .env'
            );
            return;
        }

        User::updateOrCreate(
            [
                // Unique identifier
                'email' => env('ADMIN_EMAIL'),
            ],
            [
                'name'                 => 'Admin GoPlant',
                'password'             => Hash::make(env('ADMIN_PASSWORD')),
                'is_admin'             => true,

                // bypass sistem verifikasi & OTP
                'email_verified_at'    => Carbon::now(),
                'email_otp_expires_at' => null,
            ]
        );

        $this->command->info('Admin GoPlant berhasil dibuat / diperbarui.');
    }
}
