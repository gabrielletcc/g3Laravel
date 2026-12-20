<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// unavailable -> maintenance.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('accommodations')->where('availability_status', 'unavailable')->update(['availability_status' => 'maintenance']);
    }

    public function down(): void
    {
        DB::table('accommodations')->where('availability_status', 'maintenance')->update(['availability_status' => 'unavailable']);
        DB::table('accommodations')->where('availability_status', 'occupied')->update(['availability_status' => 'available']);
    }
};