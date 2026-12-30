<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_lihat_dan_ubah_profil(): void
    {
        $user = User::factory()->create()->fresh();

        $this->actingAs($user)->get('/profil')->assertOk()->assertJson(['level' => 'baru']);

        $this->put('/profil', ['name' => 'Tia', 'phone' => '08123']);

        $this->assertSame('Tia', $user->fresh()->name);
    }
}