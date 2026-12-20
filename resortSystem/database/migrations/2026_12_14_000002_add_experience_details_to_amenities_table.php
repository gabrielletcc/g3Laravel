<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Experience details + seeds the default experiences.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            $table->text('overview')->nullable()->after('description');
            $table->string('unit_label')->default('guest')->after('price_per_use');
            $table->string('counter_label')->default('No. of guests')->after('unit_label');
            $table->smallInteger('guests_per_unit')->default(1)->after('counter_label');
            $table->string('image_path')->nullable()->after('guests_per_unit');
        });

        $experiences = [
            [
                'Morning Gourmet Buffet',
                'Freshly baked pastries, artisanal cheeses, seasonal fruits, and locally sourced mains.',
                'Start your day with a rich spread of freshly baked pastries, artisanal cheeses, seasonal fruits, and locally sourced main dishes prepared fresh daily.',
                1200, 'guest', 'No. of guests', 1, 'images/experiences/gourmet-buffet.jpg',
            ],
            [
                'The Luna Spa',
                'Tailored massage therapies, holistic body treatments, and aromatic steam baths.',
                'Reclaim your peace with tailored massage therapies, holistic body treatments, and aromatic steam baths designed to melt away daily stress.',
                3500, 'session', 'No. of sessions', 1, 'images/experiences/luna-spa.jpg',
            ],
            [
                'Guided Evening Stargazing',
                'Nightly lounge access under the open sky with firepits and botanical infusions.',
                'Unwind with nightly lounge access under the open sky, complete with cozy firepits and warm, signature botanical infusions.',
                1500, 'guest', 'No. of guests', 1, 'images/experiences/stargazing.jpg',
            ],
            [
                'Moonlighting Floating Breakfast',
                'Tropical breakfast platter on a floating tray in your villa pool or plunge pool.',
                'Enjoy a signature tropical breakfast platter served on a handcrafted floating tray inside your private villa pool or plunge pool.',
                2500, 'tray', 'No. of trays', 2, 'images/experiences/floating-breakfast.jpg',
            ],
            [
                'Sunset Yoga & Sound Bath',
                'Open-air yoga at dusk, then an acoustic sound bath under the emerging stars.',
                'Re-center your body and mind with guided open-air yoga sessions at dusk, followed by a soothing acoustic sound bath under the emerging stars.',
                1800, 'guest', 'No. of guests', 1, 'images/experiences/sunset-yoga.jpg',
            ],
            [
                'Moonlit Private Dining',
                'Multi-course dinner on a private garden or poolside, by candlelight.',
                'An intimate multi-course culinary journey set on a private garden deck or poolside lounge, illuminated by candlelight and moonlight.',
                6000, 'couple', 'No. of couples', 2, 'images/experiences/private-dining.jpg',
            ],
            [
                'Coastal Nature & Cave Excursions',
                'Guided morning boat outings or paddleboarding to hidden coves along Batangas.',
                'Guided morning boat outings or paddleboarding trips to explore nearby hidden coves and pristine beaches along the Batangas coast.',
                3000, 'guest', 'No. of guests', 1, 'images/experiences/cave-excursions.jpg',
            ],
            [
                'Craft Mixology & Tapas at Eclipse Lounge',
                'Handcrafted cocktails with property-grown herbs, paired with local tapas.',
                'Unwind in the evening with handcrafted cocktails infused with fresh herbs grown right on the property, paired with artisanal local tapas.',
                2200, 'guest', 'No. of guests', 1, 'images/experiences/eclipse-lounge.jpg',
            ],
        ];

        foreach ($experiences as [$name, $description, $overview, $price, $unit, $counter, $perUnit, $image]) {
            DB::table('amenities')->updateOrInsert(
                ['amenity_name' => $name],
                [
                    'description' => $description,
                    'overview' => $overview,
                    'price_per_use' => $price,
                    'unit_label' => $unit,
                    'counter_label' => $counter,
                    'guests_per_unit' => $perUnit,
                    'image_path' => $image,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::table('amenities', function (Blueprint $table) {
            $table->dropColumn(['overview', 'unit_label', 'counter_label', 'guests_per_unit', 'image_path']);
        });
    }
};
