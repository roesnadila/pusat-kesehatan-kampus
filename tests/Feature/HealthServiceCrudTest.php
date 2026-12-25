<?php

namespace Tests\Feature;

use App\Models\HealthService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_view_update_and_delete_health_service(): void
    {
        $admin = User::factory()->admin()->create();

        // Create
        $createResponse = $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Klinik Fisioterapi Kampus',
            'description' => 'Terapi fisik untuk cedera olahraga mahasiswa.',
            'staff_name' => 'Budi Santoso, S.Ft.',
            'staff_role' => 'Fisioterapis',
            'service_day' => 'Selasa & Kamis',
            'start_time' => '09:00',
            'end_time' => '14:00',
            'location' => 'Ruang Rehabilitasi Lt. 2',
            'extension' => 'Ext. 210',
            'status' => HealthService::STATUS_ACTIVE,
        ]);

        $createResponse->assertRedirect(route('admin.services.index'));
        $service = HealthService::where('slug', 'klinik-fisioterapi-kampus')->firstOrFail();

        // View in admin & public
        $this->actingAs($admin)->get(route('admin.services.show', $service))->assertOk()->assertSee('Budi Santoso, S.Ft.');
        $this->get(route('services.show', $service->slug))->assertOk()->assertSee('Klinik Fisioterapi Kampus');

        // Update
        $updateResponse = $this->actingAs($admin)->put(route('admin.services.update', $service), [
            'name' => 'Klinik Fisioterapi & Pemulihan',
            'slug' => 'klinik-fisioterapi-kampus',
            'description' => 'Layanan diperbarui dengan jam tambahan.',
            'staff_name' => 'Budi Santoso, S.Ft.',
            'staff_role' => 'Fisioterapis Senior',
            'service_day' => 'Senin – Kamis',
            'start_time' => '08:30',
            'end_time' => '15:00',
            'location' => 'Ruang Rehabilitasi Lt. 2',
            'extension' => 'Ext. 210',
            'status' => HealthService::STATUS_INACTIVE,
        ]);

        $updateResponse->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('health_services', [
            'id' => $service->id,
            'name' => 'Klinik Fisioterapi & Pemulihan',
            'status' => HealthService::STATUS_INACTIVE,
        ]);

        // Delete
        $this->actingAs($admin)->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('health_services', ['id' => $service->id]);
    }

    public function test_health_service_validation_and_unique_slug_are_enforced(): void
    {
        $admin = User::factory()->admin()->create();
        HealthService::factory()->create(['slug' => 'poli-umum']);

        $response = $this->actingAs($admin)->post(route('admin.services.store'), [
            'name' => 'Poli Umum',
            'slug' => 'poli-umum',
            'description' => '',
            'staff_name' => 'dr. Uji',
            'service_day' => 'Senin',
            'start_time' => '14:00',
            'end_time' => '10:00',
            'location' => 'Ruang 1',
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors(['slug', 'description', 'end_time']);
    }

    public function test_editor_can_manage_health_service(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.services.store'), [
            'name' => 'Pemeriksaan Tekanan Darah',
            'description' => 'Layanan skrining tekanan darah harian.',
            'staff_name' => 'Ns. Rani',
            'service_day' => 'Senin – Jumat',
            'start_time' => '08:00',
            'end_time' => '12:00',
            'location' => 'Lobby Klinik Lt. 1',
            'status' => HealthService::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('health_services', [
            'slug' => 'pemeriksaan-tekanan-darah',
            'created_by' => $editor->id,
        ]);
    }
}
