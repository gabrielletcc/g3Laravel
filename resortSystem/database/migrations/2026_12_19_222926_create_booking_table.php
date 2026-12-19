<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->integer('reservation_id'); // int4, tulad ng sa reservations
            $table->foreign('reservation_id')
                ->references('reservation_id')->on('reservations')
                ->cascadeOnDelete();
            $table->string('xendit_reference')->unique();
            $table->string('xendit_session_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('unpaid'); // unpaid | paid | failed
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
