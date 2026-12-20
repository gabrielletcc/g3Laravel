<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Renames users.id to user_id on older databases.
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'id') && !Schema::hasColumn('users', 'user_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('id', 'user_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'user_id') && !Schema::hasColumn('users', 'id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('user_id', 'id');
            });
        }
    }
};