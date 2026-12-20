<?php

namespace Tests\Feature\Customer;

use App\Models\Accommodation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

// Step 2 footer suggests a villa for the group until one is chosen.
class VillaRecommendationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // start from just these test villas
        DB::table('accommodations')->delete();

        $this->villa('Small Pick', 2, 2, 8000);
        $this->villa('Snug Four', 4, 2, 14000);
        $this->villa('Family Six', 6, 4, 18000);
        $this->villa('Grand Six', 6, 6, 25000);
        $this->villa('Big Ten', 10, 6, 12000);
    }

    private function villa(string $name, int $capacity, int $min, int $price): void
    {
        $villa = Accommodation::create([
            'accommodation_name' => $name,
            'description' => 'Test villa',
            'capacity' => $capacity,
            'price_per_night' => $price,
            'availability_status' => Accommodation::STATUS_AVAILABLE,
        ]);
        DB::table('accommodations')->where('accommodation_id', $villa->getKey())->update(['min_guests' => $min]);
    }

    private function search(int $adults, string $sort = 'recommended')
    {
        return $this->get(route('booking.villas', [
            'check_in_date' => today()->addDays(3)->toDateString(),
            'check_out_date' => today()->addDays(5)->toDateString(),
            'rooms' => 1,
            'adults' => $adults,
            'children' => 0,
            'sort' => $sort,
        ]));
    }

    public function test_recommends_the_best_fit_for_the_group_by_default(): void
    {
        $this->search(2)->assertOk()->assertSeeInOrder(['Recommended for 2 guests', 'Small Pick', 'Select this villa']);
        $this->search(3)->assertOk()->assertSeeInOrder(['Recommended for 3 guests', 'Snug Four']);
        $this->search(5)->assertOk()->assertSeeInOrder(['Recommended for 5 guests', 'Family Six']);
    }

    public function test_the_pick_follows_the_price_and_capacity_sorts(): void
    {
        $this->search(5, 'price')->assertOk()->assertSeeInOrder(['Best price for 5 guests', 'Big Ten']);
        $this->search(2, 'capacity')->assertOk()->assertSeeInOrder(['Most space for 2 guests', 'Big Ten']);
    }

    public function test_the_footer_shows_the_chosen_villa_once_one_is_selected(): void
    {
        $this->search(2);
        $snug = Accommodation::where('accommodation_name', 'Snug Four')->value('accommodation_id');

        $this->post(route('booking.select-villa'), ['accommodation_id' => $snug]);

        $this->get(route('booking.villas'))
            ->assertOk()
            ->assertDontSee('Recommended for 2 guests')
            ->assertSee('Continue to experiences');
    }
}
