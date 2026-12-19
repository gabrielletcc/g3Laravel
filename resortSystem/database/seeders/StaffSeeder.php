<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Staff accounts to sign in to /admin/login. Passwords come from .env
 * (ADMIN_SEED_PASSWORD) and default to "password" for local use only:
 * change them from the Users page, and never seed defaults in production.
 */
class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_SEED_PASSWORD', 'password');

        $accounts = [
            ['name' => 'Admin User', 'username' => 'admin', 'email' => 'admin@casadeluna.ph', 'role' => User::ROLE_ADMIN],
            ['name' => 'Front Desk Staff', 'username' => 'frontdesk01', 'email' => 'frontdesk@casadeluna.ph', 'role' => User::ROLE_EMPLOYEE],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['username' => $account['username']],
                $account + ['password' => $password, 'email_verified_at' => now()],
            );
        }
    }
}
