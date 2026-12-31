<?php

namespace Tests\Feature\Admin;

use App\Models\ExamType;
use App\Models\Room;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_patient_est_refuse(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['services', 'rooms', 'exam-types'] as $page) {
            $this->get("/admin/$page")->assertForbidden();
        }
    }

    public function test_un_admin_ouvre_les_pages_et_ajoute(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());

        foreach (['services', 'rooms', 'exam-types'] as $page) {
            $this->get("/admin/$page")->assertOk();
            $this->get("/admin/$page/create")->assertOk();
        }

        $this->post('/admin/services', ['name' => 'Service test'])->assertSessionHasNoErrors();
        $service = Service::where('name', 'Service test')->firstOrFail();

        $this->post('/admin/rooms', ['name' => 'Salle test', 'device_type' => 'mri', 'service_id' => $service->id, 'status' => 'active'])
            ->assertSessionHasNoErrors();
        $this->post('/admin/exam-types', ['name' => 'Examen test', 'duration_minutes' => 20, 'specialty_id' => 1, 'device_type' => 'mri', 'is_active' => 1])
            ->assertSessionHasNoErrors();

        $room = Room::where('name', 'Salle test')->firstOrFail();
        $exam = ExamType::where('name', 'Examen test')->firstOrFail();
        $this->get("/admin/services/{$service->id}/edit")->assertOk();
        $this->get("/admin/rooms/{$room->id}/edit")->assertOk();
        $this->get("/admin/exam-types/{$exam->id}/edit")->assertOk();

        // Un service qui contient une salle ne se supprime pas.
        $this->delete("/admin/services/{$service->id}")->assertSessionHasErrors('name');
        $this->delete("/admin/rooms/{$room->id}");
        $this->delete("/admin/exam-types/{$exam->id}");
        $this->assertModelMissing($room);
        $this->assertModelMissing($exam);
    }

    public function test_les_valeurs_invalides_sont_refusees(): void
    {
        $this->actingAs(User::factory()->role('admin')->create());

        $this->post('/admin/rooms', ['name' => 'X', 'device_type' => 'abc', 'service_id' => 999, 'status' => 'abc'])
            ->assertSessionHasErrors(['device_type', 'service_id', 'status']);
        $this->post('/admin/exam-types', ['name' => 'X', 'duration_minutes' => 0])
            ->assertSessionHasErrors('duration_minutes');
    }
}
