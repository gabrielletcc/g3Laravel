<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Availability used by the admin side: available, occupied (a guest is
 * checked in) or maintenance (closed to new bookings). "unavailable" becomes
 * "maintenance".
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->setStatuses(['available', 'unavailable', 'occupied', 'maintenance']);
        DB::table('accommodations')->where('availability_status', 'unavailable')->update(['availability_status' => 'maintenance']);
        $this->setStatuses(['available', 'occupied', 'maintenance']);
    }

    public function down(): void
    {
        $this->setStatuses(['available', 'unavailable', 'occupied', 'maintenance']);
        DB::table('accommodations')->where('availability_status', 'maintenance')->update(['availability_status' => 'unavailable']);
        DB::table('accommodations')->where('availability_status', 'occupied')->update(['availability_status' => 'available']);
        $this->setStatuses(['available', 'unavailable']);
    }

    private function setStatuses(array $values): void
    {
        Schema::table('accommodations', function (Blueprint $table) use ($values) {
            $table->enum('availability_status', $values)->default('available')->change();
        });
    }
};
