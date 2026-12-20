<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// username, role and must_change_password on users.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // nullable, accounts made while booking have no username
            $table->string('username', 50)->nullable()->unique()->after('name');
            $table->enum('role', ['admin', 'employee', 'customer'])->default('customer')->after('email')->index();
            // true = on a temp password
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
