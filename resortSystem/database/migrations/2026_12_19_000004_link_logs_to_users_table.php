<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * logs.user_id was a string with no real foreign key. Make it a nullable
 * reference to users.user_id (kept as NULL if the user is ever deleted, so
 * the log line survives) and index the timestamp for the date filters.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logs', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        Schema::table('logs', function (Blueprint $table) {
            $table->foreign('user_id')->references('user_id')->on('users')->nullOnDelete();
            $table->index('dateTime');
        });
    }

    public function down(): void
    {
        Schema::table('logs', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['dateTime']);
        });

        Schema::table('logs', function (Blueprint $table) {
            $table->string('user_id')->change();
        });
    }
};
