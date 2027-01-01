<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\ExamType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_voit_seulement_les_medecins_actifs(): void
    {
        foreach (['Visible' => true, 'Masque' => false] as $name => $active) {
            $user = User::factory()->role('doctor')->create(['last_name' => $name]);
            $user->forceFill(['is_active' => $active])->save();
            Doctor::create(['user_id' => $user->id, 'specialty_id' => 1]);
        }

        $this->get('/medecins')->assertOk()
            ->assertSee('Visible')->assertDontSee('Masque')->assertDontSee($user->email);
    }

    public function test_un_examen_desactive_n_est_pas_affiche(): void
    {
        // Nom unique : « IRM » figure aussi dans le pied de page.
        $hidden = ExamType::firstOrFail();
        $hidden->update(['name' => 'Examen masqué', 'is_active' => false]);

        $this->get('/examens')->assertOk()
            ->assertDontSee($hidden->name)
            ->assertSee(ExamType::where('is_active', true)->firstOrFail()->name);
    }
}
