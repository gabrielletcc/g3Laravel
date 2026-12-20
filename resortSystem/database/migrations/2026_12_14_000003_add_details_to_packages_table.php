<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// max_guests and photo on packages + seeds the default packages.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->smallInteger('max_guests')->default(2)->after('price');
            $table->string('image_path')->nullable()->after('inclusions_details');
        });

        $packages = [
            [
                'package_name' => 'Romance Package',
                'description' => 'An intimate escape for couples celebrating something special.',
                'price' => 11000.00,
                'max_guests' => 2,
                'inclusions_details' => "Moonlit Private Dining for 2 (once)\nCouples treatment at The Luna Spa\nMoonlighting Floating Breakfast",
                'image_path' => 'images/packages/romance.jpg',
            ],
            [
                'package_name' => 'Family Escape',
                'description' => 'Easy, memorable days for the whole family.',
                'price' => 9000.00,
                'max_guests' => 4,
                'inclusions_details' => "Morning Gourmet Buffet daily\nCoastal Nature & Cave Excursion\nGuided Evening Stargazing",
                'image_path' => 'images/packages/family-escape.jpg',
            ],
            [
                'package_name' => 'Celebration Package',
                'description' => 'For birthdays, anniversaries, and milestones with your group.',
                'price' => 14000.00,
                'max_guests' => 10,
                'inclusions_details' => "Moonlit Private Dining setup\nCraft Mixology & Tapas at Eclipse Lounge\nCelebration cake & villa decor",
                'image_path' => 'images/packages/celebration.jpg',
            ],
        ];

        foreach ($packages as $package) {
            DB::table('packages')->updateOrInsert(
                ['package_name' => $package['package_name']],
                $package + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['max_guests', 'image_path']);
        });
    }
};
