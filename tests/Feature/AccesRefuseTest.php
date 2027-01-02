<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesRefuseTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_acces_refuse_est_journalise(): void
    {
        $this->withoutVite();
        $user = User::factory()->role('nurse')->create();

        $this->actingAs($user)->get('/admin/demandes')->assertForbidden();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'access_denied',
            'resource_type' => 'admin.account-requests',
            'status' => 'failure',
        ]);
    }
}