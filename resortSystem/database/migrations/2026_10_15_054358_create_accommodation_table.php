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
        Schema::create('accommodation', function (Blueprint $table) {
            $table->id('accommodation_id'); // id() is already the primary key
            $table->string('accommodation_name')->unique();
            $table->text('description')->nullable();
            $table->smallInteger('capacity')->unsigned();
            $table->decimal('price_per_night');
            $table->enum('availability_status',['available', 'unavailable', 'maintenance'])->default('Available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accommodation');
    }
};
