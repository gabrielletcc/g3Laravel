<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Add-ons picked per reservation.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation_experiences', function (Blueprint $table) {
            $table->id('reservation_experience_id');
            $table->integer('reservation_id');
            $table->integer('amenity_id');
            $table->smallInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_experiences');
    }
};
