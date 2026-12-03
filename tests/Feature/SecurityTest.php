<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_a_strong_password_and_unique_login(): void
    {
        $registration = [
            'name' => 'Тест',
            'email' => 'test@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ];

        $this->postJson('/register', $registration)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $registration['password'] = $registration['password_confirmation'] = 'Strong123!';
        $this->post('/register', $registration)->assertRedirect(route('profil'));

        $user = User::where('email', $registration['email'])->sole();
        $this->assertTrue(Hash::check($registration['password'], $user->password));

        $this->postJson('/register', $registration)
            ->assertUnprocessable()
            ->assertJsonPath('errors.email.0', 'Пользователь с таким email уже зарегистрирован.');
    }

    public function test_login_uses_the_unique_email(): void
    {
        $user = User::create(['name' => 'Тест', 'email' => 'test@example.com', 'password' => 'Strong123!']);

        $this->postJson('/login', ['email' => $user->name, 'password' => 'Strong123!'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->post('/login', ['email' => $user->email, 'password' => 'Strong123!'])
            ->assertRedirect(route('profil'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_routes_redirect_guests_and_regular_users_to_403(): void
    {
        $this->get('/admin')->assertRedirect(route('403'));
        $this->get('/403')->assertForbidden();

        $user = User::create(['name' => 'Тест', 'email' => 'test@example.com', 'password' => 'Strong123!']);
        $this->actingAs($user)->post('/admin/products')->assertRedirect(route('403'));

        $user->update(['is_admin' => true]);
        $this->get('/admin')->assertOk();
    }

    public function test_repeated_login_requests_are_rate_limited(): void
    {
        for ($request = 0; $request < 10; $request++) {
            $this->postJson('/login')->assertUnprocessable();
        }

        $this->postJson('/login')
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonStructure(['message']);

        $this->get('/login')->assertOk();
    }

    public function test_repeated_registrations_are_rate_limited(): void
    {
        for ($request = 0; $request < 5; $request++) {
            $this->postJson('/register')->assertUnprocessable();
        }

        $this->postJson('/register')->assertStatus(429)->assertHeader('Retry-After');
    }

    public function test_repeated_public_requests_are_rate_limited(): void
    {
        for ($request = 0; $request < 120; $request++) {
            $this->get('/login')->assertOk();
        }

        $this->get('/login')
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertSee('Слишком много запросов');
    }
}
