<?php

namespace Tests\Feature\Admin;

use App\Models\Accommodation;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Base for admin tests. Logged in as admin, with helpers for test data.
abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create(['name' => 'Admin User', 'username' => 'admin']);
        $this->actingAs($this->admin);
    }

    protected function accommodation(array $attributes = []): Accommodation
    {
        static $n = 0;

        return Accommodation::create($attributes + [
            'accommodation_name' => 'Test Villa '.++$n,
            'description' => 'A villa for tests',
            'capacity' => 4,
            'price_per_night' => 8500,
            'availability_status' => Accommodation::STATUS_AVAILABLE,
        ]);
    }

    protected function reservation(Accommodation $accommodation, string $status, int $offset = 5, int $nights = 2): Reservation
    {
        return Reservation::create([
            'accommodation_id' => $accommodation->getKey(),
            'check_in_date' => today()->addDays($offset),
            'check_out_date' => today()->addDays($offset + $nights),
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'email' => 'maria@email.com',
            'total_price' => $nights * (float) $accommodation->price_per_night,
            'status' => $status,
        ]);
    }
}
