<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Payments table (Xendit).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            // Same type as reservations.reservation_id ($table->id() = unsigned bigint),
            // otherwise MySQL rejects the foreign key (errno 150).
            $table->unsignedBigInteger('reservation_id');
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

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
