<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_logout_login(): void
    {
        $this->post('/register', [
            'name' => 'Tes', 'email' => 'tes@contoh.com', 'phone' => '08123',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', ['email' => 'tes@contoh.com', 'password' => 'rahasia123']);
        $this->assertAuthenticated();
    }
}