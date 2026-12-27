<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthAndPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_login_and_logout(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'new@pizza.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('menu.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'new@pizza.com',
            'role' => 'customer',
        ]);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'new@pizza.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard.customer'));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@pizza.com',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_can_reset_password_and_update_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@pizza.com',
            'password' => 'oldpassword1',
            'role' => 'customer',
        ]);

        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('newpassword1', $user->fresh()->password));

        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Updated Name', 'email' => 'reset@pizza.com'])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('Updated Name', $user->fresh()->name);
    }
}
