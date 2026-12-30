<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // Data akun contoh untuk tes
    private array $akun = [
        'name' => 'Tes',
        'email' => 'tes@contoh.com',
        'phone' => '08123',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ];

    public function test_register_logout_login(): void
    {
        $this->post('/register', $this->akun)->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', ['email' => 'tes@contoh.com', 'password' => 'rahasia123']);
        $this->assertAuthenticated();
    }

    public function test_verifikasi_otp(): void
    {
        $this->post('/register', $this->akun);

        // ganti kode acak dengan kode yang kita tahu
        DB::table('otps')->update(['code_hash' => Hash::make('123456')]);

        $this->post('/verify-otp', ['code' => '123456'])->assertRedirect('/');

        $this->assertNotNull(auth()->user()->fresh()->email_verified_at);
    }
}