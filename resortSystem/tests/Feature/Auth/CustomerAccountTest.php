<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Guest sign up, sign in and password reset.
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

    public function test_forgot_password_page_sends_a_reset_link_without_revealing_accounts(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = User::factory()->create(['username' => 'tomblyth', 'email' => 'tom@email.com']);

        $this->get(route('login'))->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk()->assertSee('Send reset link');

        $this->from(route('password.request'))
            ->post(route('password.email'), ['identity' => 'tomblyth'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');
        \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\ResetPassword::class);

        // An unknown account gets the very same answer.
        $this->from(route('password.request'))
            ->post(route('password.email'), ['identity' => 'nobody@email.com'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        $this->from(route('password.request'))
            ->post(route('password.email'), ['identity' => ''])
            ->assertSessionHasErrors('identity');
    }

    public function test_reset_link_page_matches_the_side_the_account_belongs_to(): void
    {
        $guest = User::factory()->create(['email' => 'tom@email.com']);
        $staff = User::factory()->employee()->create(['email' => 'desk@casadeluna.ph']);

        $this->get(route('password.reset', ['token' => 'abc', 'email' => $guest->email]))
            ->assertOk()
            ->assertSee('customer.css')
            ->assertSee('value="tom@email.com"', false);

        $this->get(route('password.reset', ['token' => 'abc', 'email' => $staff->email]))
            ->assertOk()
            ->assertSee('admin.css');

        // Unknown or missing email: the customer page, which reveals nothing.
        $this->get(route('password.reset', ['token' => 'abc']))->assertOk()->assertSee('customer.css');
    }

    public function test_customers_can_reset_their_password_from_the_link(): void
    {
        $guest = User::factory()->create(['email' => 'tom@email.com']);
        $token = \Illuminate\Support\Facades\Password::createToken($guest);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => 'tom@email.com',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('login'))->assertSessionHas('status');

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpass123', $guest->fresh()->password));
    }

    public function test_reset_email_uses_the_casa_de_luna_layout(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = User::factory()->create(['name' => 'Tom Blyth', 'email' => 'tom@email.com']);

        $this->post(route('password.email'), ['identity' => 'tom@email.com']);

        \Illuminate\Support\Facades\Notification::assertSentTo($user, \Illuminate\Auth\Notifications\ResetPassword::class,
            function ($notification) use ($user) {
                $mail = $notification->toMail($user);
                $html = (string) $mail->render();

                return $mail->subject === 'Reset your Casa de Luna password'
                    && $mail->from[1] === 'Casa de Luna'
                    && str_contains($html, 'Dear Tom,')
                    && str_contains($html, 'Casa de Luna')
                    && str_contains($html, e(route('password.reset', ['token' => $notification->token, 'email' => 'tom@email.com'])));
            });
    }
}
