<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 2026_12_19_000003 renamed the statuses in the data, but the column itself
 * was still enum('available', 'unavailable'), so saving "occupied" (check in)
 * or "maintenance" (check out, delete a villa) was refused by the database.
 * This widens the column to the statuses Accommodation::STATUSES uses.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Allow old and new values together first, so no existing row is rejected while converting.
        Schema::table('accommodations', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'unavailable', 'occupied', 'maintenance'])->default('available')->change();
        });

        DB::table('accommodations')->where('availability_status', 'unavailable')->update(['availability_status' => 'maintenance']);

        Schema::table('accommodations', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'occupied', 'maintenance'])->default('available')->change();
        });
    }

    public function down(): void
    {
        Schema::table('accommodations', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'unavailable', 'occupied', 'maintenance'])->default('available')->change();
        });

        DB::table('accommodations')->where('availability_status', 'maintenance')->update(['availability_status' => 'unavailable']);
        DB::table('accommodations')->where('availability_status', 'occupied')->update(['availability_status' => 'available']);

        Schema::table('accommodations', function (Blueprint $table) {
            $table->enum('availability_status', ['available', 'unavailable'])->default('available')->change();
        });
    }
};
