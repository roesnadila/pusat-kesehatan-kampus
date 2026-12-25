<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/layanan')->assertRedirect('/login');
        $this->get('/admin/artikel')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@kampus.test',
            'password' => Hash::make('SecretPass#32'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@kampus.test',
            'password' => 'SecretPass#32',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Statistik');
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->admin()->create([
            'email' => 'nonaktif@kampus.test',
            'password' => Hash::make('SecretPass#32'),
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'nonaktif@kampus.test',
            'password' => 'SecretPass#32',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_editor_receives_403_forbidden_on_admin_only_routes(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/layanan')->assertOk();
        $this->actingAs($editor)->get('/admin/artikel')->assertOk();

        // Mandatory 403 checks
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->get('/admin/hero-slides')->assertForbidden();
        $this->actingAs($editor)->get('/admin/media')->assertForbidden();
    }

    public function test_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@kampus.test',
            'role' => User::ROLE_EDITOR,
            'is_active' => '1',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'editor.baru@kampus.test',
            'role' => User::ROLE_EDITOR,
        ]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
