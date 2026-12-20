<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Villa details for the guest site + seeds the 5 villas.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accommodations', function (Blueprint $table) {
            $table->string('category')->nullable()->after('accommodation_name');
            $table->string('villa_type')->nullable()->after('category');
            $table->smallInteger('min_guests')->default(1)->after('capacity');
            $table->smallInteger('size_sqm')->nullable()->after('min_guests');
            $table->string('bed_setup')->nullable()->after('size_sqm');
            $table->text('overview')->nullable()->after('bed_setup');
            $table->text('highlights')->nullable()->after('overview');
            $table->string('image_path')->nullable()->after('highlights');
        });

        $villas = [
            [
                'accommodation_name' => 'Luna Suite',
                'category' => 'Couples Sanctuary',
                'villa_type' => 'Garden Studio Suite',
                'description' => 'Open-concept studio retreat with a private garden sun terrace and an outdoor rain shower.',
                'overview' => 'Open-concept studio layout featuring custom oak timber furnishings, a plush pillow-top king bed, a private garden sun terrace, and a spa-inspired indoor/outdoor rain shower enclosed by tropical foliage. Includes high-speed Wi-Fi, a smart TV, and a mini bar stocked with local teas.',
                'capacity' => 2,
                'min_guests' => 2,
                'size_sqm' => 45,
                'bed_setup' => '1 King Bed',
                'highlights' => 'Private garden sun terrace, Indoor/outdoor rain shower, Mini bar with local teas',
                'price_per_night' => 8500.00,
                'image_path' => 'images/villas/luna-suite.jpg',
            ],
            [
                'accommodation_name' => 'Villa Solstice',
                'category' => 'Couples Sanctuary',
                'villa_type' => 'Private Pool Villa',
                'description' => 'Indoor-outdoor villa opening onto a private plunge pool and daybed terrace.',
                'overview' => 'A seamless indoor-outdoor sanctuary featuring a master bedroom, a separate indoor lounge, and floor-to-ceiling glass doors opening onto a private 15 sqm plunge pool and daybed terrace. Equipped with a deep soaking tub, double vanity, and premium bluetooth speaker system.',
                'capacity' => 4,
                'min_guests' => 2,
                'size_sqm' => 75,
                'bed_setup' => '1 King + optional daybed',
                'highlights' => 'Private plunge pool, Daybed terrace, Soaking tub',
                'price_per_night' => 14000.00,
                'image_path' => 'images/villas/villa-solstice.jpg',
            ],
            [
                'accommodation_name' => 'Crescent Haven',
                'category' => 'Family Villa',
                'villa_type' => 'Courtyard Villa',
                'description' => 'Two-bedroom family layout around a private courtyard, with two ensuite bathrooms.',
                'overview' => 'A two-bedroom family layout arranged around a central private courtyard. Features two ensuite bathrooms, a covered dining terrace, a wet bar, and direct access to the main resort gardens. Includes dual smart TVs and child-friendly safety features.',
                'capacity' => 6,
                'min_guests' => 4,
                'size_sqm' => 110,
                'bed_setup' => '1 King + 2 Queen',
                'highlights' => 'Private courtyard, Two ensuite bathrooms, Kids corner',
                'price_per_night' => 18500.00,
                'image_path' => 'images/villas/crescent-haven.jpg',
            ],
            [
                'accommodation_name' => 'The Celestial Villa',
                'category' => 'Flagship Residence',
                'villa_type' => 'Infinity Pool Residence',
                'description' => 'Two-bedroom residence with a heated infinity dip pool and 24/7 butler service.',
                'overview' => 'Our pinnacle two-bedroom luxury residence featuring an expansive living lounge, kitchenette, and a private heated infinity dip pool. Both master suites offer walk-in closets and freestanding marble bathtubs. Includes 24/7 dedicated butler service and complimentary daily fruit bowl.',
                'capacity' => 6,
                'min_guests' => 6,
                'size_sqm' => 160,
                'bed_setup' => '2 King Beds',
                'highlights' => 'Heated infinity dip pool, 24/7 butler service, Ocean view',
                'price_per_night' => 24500.00,
                'image_path' => 'images/villas/celestial-villa.jpg',
            ],
            [
                'accommodation_name' => 'Starlight Pavilion',
                'category' => 'Grand Group Retreat',
                'villa_type' => 'Multi-level Pavilion',
                'description' => 'Multi-level group villa with three master bedrooms and a rooftop stargazing deck.',
                'overview' => 'A sprawling multi-level villa designed for groups and celebrations. Features three master bedrooms, a full kitchen, an extended private swimming pool, and an exclusive rooftop stargazing deck complete with an outdoor fire pit and dining lounge.',
                'capacity' => 10,
                'min_guests' => 8,
                'size_sqm' => 240,
                'bed_setup' => '2 King + 4 Twin',
                'highlights' => 'Three master bedrooms, Rooftop stargazing deck, Group dining hall',
                'price_per_night' => 32000.00,
                'image_path' => 'images/villas/starlight-pavilion.jpg',
            ],
        ];

        foreach ($villas as $villa) {
            DB::table('accommodations')->updateOrInsert(
                ['accommodation_name' => $villa['accommodation_name']],
                $villa + ['availability_status' => 'available', 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::table('accommodations', function (Blueprint $table) {
            $table->dropColumn(['category', 'villa_type', 'min_guests', 'size_sqm', 'bed_setup', 'overview', 'highlights', 'image_path']);
        });
    }
};
