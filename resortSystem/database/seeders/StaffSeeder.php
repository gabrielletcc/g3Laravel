<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Default staff logins: admin / frontdesk01.
// Password from ADMIN_SEED_PASSWORD in .env (defaults to "password", local only).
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
