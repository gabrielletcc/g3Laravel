<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer')->after('password');
        });

        $accounts = [
            [
                'name' => 'Casa de Luna Admin',
                'email' => 'admin@casadeluna.test',
                'password' => 'LunaAdmin@2026',
                'role' => 'admin',
            ],
            [
                'name' => 'Front Desk Staff',
                'email' => 'staff@casadeluna.test',
                'password' => 'LunaStaff@2026',
                'role' => 'staff',
            ],
        ];

        foreach ($accounts as $account) {
            DB::table('users')->updateOrInsert(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('users')->whereIn('email', ['admin@casadeluna.test', 'staff@casadeluna.test'])->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
