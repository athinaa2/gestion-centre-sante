<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompteDesactiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_compte_desactive_perd_sa_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/home')->assertOk();

        $user->forceFill(['is_active' => false])->save();

        $this->get('/home')->assertRedirect('/login');
        $this->assertGuest();
    }
}
