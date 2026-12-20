<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// New reservation statuses + workflow columns (confirmed -> approved).
return new class extends Migration
{
    private const OLD = ['pending', 'confirmed', 'cancelled'];

    private const NEW = ['pending', 'approved', 'checked_in', 'checked_out', 'declined', 'cancelled'];

    public function up(): void
    {
        $this->setStatuses(array_unique([...self::OLD, ...self::NEW]));
        DB::table('reservations')->where('status', 'confirmed')->update(['status' => 'approved']);
        $this->setStatuses(self::NEW);

        Schema::table('reservations', function (Blueprint $table) {
            $table->string('source', 20)->default('online')->after('status');
            $table->string('decline_reason')->nullable()->after('source');
            $table->text('staff_note')->nullable()->after('decline_reason');
            $table->timestamp('approved_at')->nullable()->after('staff_note');
            $table->timestamp('declined_at')->nullable()->after('approved_at');
            $table->timestamp('checked_in_at')->nullable()->after('declined_at');
            $table->timestamp('checked_out_at')->nullable()->after('checked_in_at');
            $table->index(['accommodation_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex(['accommodation_id', 'status']);
            $table->dropColumn([
                'source', 'decline_reason', 'staff_note',
                'approved_at', 'declined_at', 'checked_in_at', 'checked_out_at',
            ]);
        });

        $this->setStatuses(array_unique([...self::OLD, ...self::NEW]));
        DB::table('reservations')->whereIn('status', ['approved', 'checked_in', 'checked_out'])->update(['status' => 'confirmed']);
        DB::table('reservations')->where('status', 'declined')->update(['status' => 'cancelled']);
        $this->setStatuses(self::OLD);
    }

    private function setStatuses(array $values): void
    {
        if (DB::getDriverName() === 'pgsql') {
            $list = implode(', ', array_map(fn ($v) => "'" . $v . "'", $values));
            DB::statement('ALTER TABLE reservations DROP CONSTRAINT IF EXISTS reservations_status_check');
            DB::statement("ALTER TABLE reservations ADD CONSTRAINT reservations_status_check CHECK (status IN ($list))");

            return;
        }

        Schema::table('reservations', function (Blueprint $table) use ($values) {
            $table->enum('status', array_values($values))->default('pending')->change();
        });
    }
};