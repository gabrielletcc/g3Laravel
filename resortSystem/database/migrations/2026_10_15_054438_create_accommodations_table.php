<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Villas table.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodations', function (Blueprint $table) {
            $table->id('accommodation_id');
            $table->string('accommodation_name')->unique();
            $table->text('description');
            $table->smallInteger('capacity');
            $table->decimal('price_per_night', 10, 2);
            $table->enum('availability_status', ['available', 'unavailable'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
