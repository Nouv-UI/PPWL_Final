<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/post/projects')->assertRedirect('/login');
        $this->get('/post/dashboard')->assertRedirect('/login');
        $this->get('/post/contacts')->assertRedirect('/login');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('post.dashboard.index', absolute: false));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'salah-banget',
        ]);

        $this->assertGuest();
    }

    public function test_non_admin_user_gets_403_and_admin_gets_200(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/post/projects')->assertForbidden();
        $this->actingAs($admin)->get('/post/dashboard')->assertOk();
        $this->actingAs($admin)->get('/post/projects')->assertOk();
    }
}
