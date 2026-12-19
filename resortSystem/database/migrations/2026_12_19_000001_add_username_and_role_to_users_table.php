<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Staff sign in with a username, and every account has a role that decides
 * what it can reach: admin (everything), employee (no Users / Logs) or customer.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nullable: guests who tick "create an account" while booking get no username.
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->enum('role', ['admin', 'employee', 'customer'])->default('customer')->after('email')->index();
            // Set when an admin creates the account or resets its password.
            $table->boolean('must_change_password')->default(false)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropIndex(['role']);
            $table->dropColumn(['username', 'role', 'must_change_password']);
        });
    }
};
