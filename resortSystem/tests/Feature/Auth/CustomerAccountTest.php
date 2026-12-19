<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    private function validRegistration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Tom Blyth',
            'username' => 'tomblyth',
            'email' => 'tom@email.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'terms' => '1',
        ], $overrides);
    }

    public function test_guests_can_register_as_customers_with_a_hashed_password(): void
    {
        $this->post(route('register.store'), $this->validRegistration())->assertRedirect(route('home'));

        $user = User::where('username', 'tomblyth')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_cannot_choose_a_staff_role(): void
    {
        $this->post(route('register.store'), $this->validRegistration(['role' => 'admin']));

        $this->assertSame(User::ROLE_CUSTOMER, User::where('username', 'tomblyth')->value('role'));
    }

    public function test_registration_validates_input(): void
    {
        User::factory()->create(['username' => 'maria.s', 'email' => 'maria@email.com']);

        $this->post(route('register.store'), $this->validRegistration([
            'username' => 'maria.s',
            'email' => 'maria@email.com',
            'password_confirmation' => 'different1',
            'terms' => null,
        ]))->assertSessionHasErrors(['username', 'email', 'password', 'terms']);

        $this->assertGuest();
    }

    public function test_customers_sign_in_and_land_on_the_site_staff_land_on_admin(): void
    {
        User::factory()->create(['username' => 'guest1']);
        $this->post(route('login.attempt'), ['login' => 'guest1', 'password' => 'password'])->assertRedirect(route('home'));

        auth()->logout();

        User::factory()->admin()->create(['username' => 'boss']);
        $this->post(route('login.attempt'), ['login' => 'boss', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
    }
}
