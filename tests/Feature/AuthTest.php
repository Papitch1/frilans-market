<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_register_as_client()
    {
        $response = $this->post('/register', [
            'name' => 'Test Client',
            'email' => 'client@test.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'user_type' => 'client',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'client@test.com',
            'user_type' => 'client'
        ]);
    }

    /** @test */
    public function user_can_register_as_freelancer()
    {
        $response = $this->post('/register', [
            'name' => 'Test Freelancer',
            'email' => 'freelancer@test.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'user_type' => 'freelancer',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'freelancer@test.com',
            'user_type' => 'freelancer'
        ]);
    }

    /** @test */
    public function user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => Hash::make('Password123!')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => 'Password123!'
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function user_cannot_login_with_wrong_password()
    {
        $user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => Hash::make('Password123!')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => 'WrongPassword!'
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }
}
