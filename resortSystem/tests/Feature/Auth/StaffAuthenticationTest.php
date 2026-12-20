<?php

namespace Tests\Feature\Auth;

use App\Models\Log;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Staff login and admin page access.
class StaffAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_staff_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/reservations')->assertRedirect(route('admin.login'));
    }

    public function test_staff_can_sign_in_with_username_and_it_is_logged(): void
    {
        $admin = User::factory()->admin()->create(['username' => 'admin']);

        $this->post(route('admin.login.store'), ['login' => 'admin', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('logs', ['user_id' => $admin->user_id, 'action' => 'Logged in']);
    }

    public function test_staff_can_sign_in_with_email(): void
    {
        $employee = User::factory()->employee()->create(['email' => 'desk@casadeluna.ph']);

        $this->post(route('admin.login.store'), ['login' => 'desk@casadeluna.ph', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($employee);
    }

    public function test_wrong_password_is_rejected_with_a_message(): void
    {
        User::factory()->admin()->create(['username' => 'admin']);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), ['login' => 'admin', 'password' => 'wrong'])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_customers_cannot_use_the_staff_login(): void
    {
        User::factory()->create(['username' => 'maria']);

        $this->post(route('admin.login.store'), ['login' => 'maria', 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_customers_who_are_signed_in_cannot_open_admin_pages(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_employees_cannot_open_users_or_logs(): void
    {
        $employee = User::factory()->employee()->create();

        $this->actingAs($employee)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($employee)->get(route('admin.users'))->assertForbidden();
        $this->actingAs($employee)->get(route('admin.logs'))->assertForbidden();
    }

    public function test_sign_in_is_rate_limited(): void
    {
        User::factory()->admin()->create(['username' => 'admin']);

        foreach (range(1, 5) as $ignored) {
            $this->post(route('admin.login.store'), ['login' => 'admin', 'password' => 'wrong']);
        }

        $this->post(route('admin.login.store'), ['login' => 'admin', 'password' => 'password'])
            ->assertSessionHasErrors(['login' => 'Too many sign-in attempts. Try again in 1 minute(s).']);
        $this->assertGuest();
    }

    public function test_logging_out_writes_a_log_and_returns_to_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.logout'))->assertRedirect(route('admin.login'));

        $this->assertGuest();
        $this->assertSame('Logged out', Log::latest('logs_id')->value('action'));
    }

    public function test_temporary_password_must_be_changed_before_using_admin(): void
    {
        $employee = User::factory()->employee()->create(['must_change_password' => true]);

        $this->actingAs($employee)->get(route('admin.dashboard'))->assertRedirect(route('password.change'));

        $this->actingAs($employee)->put(route('password.change.update'), [
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertFalse($employee->fresh()->must_change_password);
        $this->actingAs($employee->fresh())->get(route('admin.dashboard'))->assertOk();
    }
}
