<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Guest details and price breakdown from the booking form.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->change();
            $table->integer('package_id')->nullable()->after('accommodation_id');
            $table->smallInteger('rooms')->default(1)->after('check_out_date');
            $table->smallInteger('adults')->default(1)->after('rooms');
            $table->smallInteger('children')->default(0)->after('adults');
            $table->string('first_name')->nullable()->after('children');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('email')->nullable()->after('last_name');
            $table->string('mobile_number')->nullable()->after('email');
            $table->text('special_requests')->nullable()->after('mobile_number');
            $table->string('payment_method')->nullable()->after('special_requests');
            $table->decimal('villa_total', 10, 2)->default(0)->after('payment_method');
            $table->decimal('package_price', 10, 2)->default(0)->after('villa_total');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn([
                'package_id',
                'rooms',
                'adults',
                'children',
                'first_name',
                'last_name',
                'email',
                'mobile_number',
                'special_requests',
                'payment_method',
                'villa_total',
                'package_price',
            ]);
        });
    }
};
