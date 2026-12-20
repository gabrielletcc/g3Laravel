<?php

namespace Tests\Feature\Admin;

use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Models\Reservation;

// Accommodations, amenities and packages pages.
class ResortManagementTest extends AdminTestCase
{
    public function test_pages_load(): void
    {
        $this->get(route('admin.accommodations'))->assertOk();
        $this->get(route('admin.amenities'))->assertOk();
        $this->get(route('admin.packages'))->assertOk();
    }

    public function test_accommodation_validation_messages(): void
    {
        $this->accommodation(['accommodation_name' => 'Villa Luna']);

        $this->postJson(route('admin.accommodations.store'), [
            'accommodation_name' => 'Villa Luna',
            'description' => '',
            'capacity' => 0,
            'price_per_night' => '',
            'availability_status' => 'closed',
        ])->assertStatus(422)->assertJsonValidationErrors([
            'accommodation_name' => 'An accommodation with this name already exists.',
            'description' => 'Required.',
            'capacity' => 'Must be at least 1.',
            'price_per_night' => 'Required.',
            'availability_status',
        ]);
    }

    public function test_accommodation_crud(): void
    {
        $this->postJson(route('admin.accommodations.store'), [
            'accommodation_name' => 'Garden Room',
            'description' => 'Cozy room for couples',
            'capacity' => 2,
            'price_per_night' => 4200,
            'availability_status' => 'available',
        ])->assertCreated()->assertJsonPath('message', 'Garden Room saved');

        $room = Accommodation::where('accommodation_name', 'Garden Room')->firstOrFail();

        // Keeping its own name is not a duplicate.
        $this->putJson(route('admin.accommodations.update', $room), [
            'accommodation_name' => 'Garden Room',
            'description' => 'Cozy room for couples',
            'capacity' => 2,
            'price_per_night' => 4500,
            'availability_status' => 'available',
        ])->assertOk();
        $this->assertDatabaseHas('logs', ['action' => 'Updated price_per_night of Garden Room from ₱4,200 to ₱4,500']);

        $this->deleteJson(route('admin.accommodations.destroy', $room))->assertOk();
        $this->assertModelMissing($room);
    }

    public function test_accommodation_with_upcoming_stays_cannot_be_deleted(): void
    {
        $villa = $this->accommodation();
        $reservation = $this->reservation($villa, Reservation::STATUS_APPROVED);

        $this->deleteJson(route('admin.accommodations.destroy', $villa))
            ->assertStatus(409)
            ->assertJsonPath('blocked', true)
            ->assertJsonPath('codes', [$reservation->code]);
        $this->assertModelExists($villa);

        $this->patchJson(route('admin.accommodations.maintenance', $villa))->assertOk();
        $this->assertSame('maintenance', $villa->fresh()->availability_status);
    }

    public function test_amenity_crud(): void
    {
        $this->postJson(route('admin.amenities.store'), [
            'amenity_name' => 'Sunset cruise',
            'description' => '90-minute boat ride around the bay',
            'price_per_use' => 2500,
        ])->assertCreated();

        $amenity = Amenity::where('amenity_name', 'Sunset cruise')->firstOrFail();

        $this->putJson(route('admin.amenities.update', $amenity), [
            'amenity_name' => 'Sunset cruise',
            'description' => 'Two-hour boat ride',
            'price_per_use' => -5,
        ])->assertJsonValidationErrors(['price_per_use' => 'Must be 0 or more.']);

        $this->deleteJson(route('admin.amenities.destroy', $amenity))->assertOk();
        $this->assertModelMissing($amenity);
    }

    public function test_package_inclusions_are_saved_one_per_line(): void
    {
        $this->postJson(route('admin.packages.store'), [
            'package_name' => 'Honeymoon Escape',
            'description' => 'A quiet two-night stay for couples',
            'inclusions' => ['2 nights, Villa Luna', ' Couples massage ', '', 'couples massage'],
            'price' => 18000,
        ])->assertCreated();

        $package = Package::where('package_name', 'Honeymoon Escape')->firstOrFail();
        $this->assertSame("2 nights, Villa Luna\nCouples massage", $package->inclusions_details);
        $this->assertSame(['2 nights, Villa Luna', 'Couples massage'], $package->inclusions_list);

        $this->putJson(route('admin.packages.update', $package), [
            'package_name' => 'Honeymoon Escape',
            'description' => 'x',
            'inclusions' => [],
            'price' => 18000,
        ])->assertJsonValidationErrors(['inclusions' => 'Add at least one inclusion.']);
    }

    public function test_employees_can_manage_the_resort(): void
    {
        $this->actingAs(\App\Models\User::factory()->employee()->create());

        $this->postJson(route('admin.amenities.store'), [
            'amenity_name' => 'Kayak rental',
            'description' => 'Per hour',
            'price_per_use' => 500,
        ])->assertCreated();
    }
}
