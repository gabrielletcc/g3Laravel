<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\Hash;

// Users page and Logs page.
class UserAndLogManagementTest extends AdminTestCase
{
    public function test_admin_creates_a_user_with_a_one_time_password(): void
    {
        $response = $this->postJson(route('admin.users.store'), [
            'name' => 'Carla Ramos',
            'username' => 'Carla.R',
            'email' => 'carla.r@casadeluna.ph',
            'role' => 'employee',
        ])->assertCreated();

        $temporary = $response->json('temporary_password');
        $user = User::where('username', 'carla.r')->firstOrFail();

        $this->assertMatchesRegularExpression('/^luna-[A-Za-z0-9]{4}-[a-z0-9]{2}$/', $temporary);
        $this->assertTrue(Hash::check($temporary, $user->password));
        $this->assertTrue($user->must_change_password);
        $this->assertSame('employee', $user->role);
        $this->assertStringNotContainsString($temporary, $response->json('html'));
    }

    public function test_user_validation(): void
    {
        $this->postJson(route('admin.users.store'), [
            'name' => '',
            'username' => 'admin',
            'email' => 'not-an-email',
            'role' => 'owner',
        ])->assertJsonValidationErrors([
            'name' => 'Required.',
            'username' => 'This username is taken.',
            'email' => 'Enter a valid email.',
            'role',
        ]);
    }

    public function test_admin_cannot_change_their_own_role(): void
    {
        $this->putJson(route('admin.users.update', $this->admin), [
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => $this->admin->email,
            'role' => 'customer',
        ])->assertJsonValidationErrors(['role' => 'You can’t change your own role.']);

        $this->putJson(route('admin.users.update', $this->admin), [
            'name' => 'Head Admin',
            'username' => 'admin',
            'email' => $this->admin->email,
        ])->assertOk();

        $this->assertSame('admin', $this->admin->fresh()->role);
        $this->assertSame('Head Admin', $this->admin->fresh()->name);
    }

    public function test_reset_password_replaces_the_old_one(): void
    {
        $user = User::factory()->employee()->create();

        $temporary = $this->postJson(route('admin.users.reset-password', $user))->assertOk()->json('temporary_password');

        $user->refresh();
        $this->assertFalse(Hash::check('password', $user->password));
        $this->assertTrue(Hash::check($temporary, $user->password));
        $this->assertTrue($user->must_change_password);
    }

    public function test_logs_filter_and_export(): void
    {
        $logger = app(ActivityLogger::class);
        $logger->record('Approved reservation RES-0001 (Villa)');
        $logger->record('Added amenity “Kayak”');

        $this->get(route('admin.logs', ['q' => 'approved']))
            ->assertOk()
            ->assertSee('Approved reservation RES-0001')
            ->assertDontSee('Added amenity');

        $this->get(route('admin.logs', ['from' => '2026-12-10', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('to');

        $csv = $this->get(route('admin.logs.export', ['q' => 'amenity']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->streamedContent();

        $this->assertStringContainsString('log_id,user,action,date_time', $csv);
        $this->assertStringContainsString('Added amenity', $csv);
        $this->assertStringNotContainsString('RES-0001', $csv);
    }
}
