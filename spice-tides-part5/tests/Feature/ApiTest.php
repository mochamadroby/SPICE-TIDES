<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\RoleCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_token_and_player_role(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Uji', 'email' => 'uji@example.com', 'role' => 'admin',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertCreated()->assertJsonPath('data.user.role', 'player')->assertJsonStructure(['data' => ['token']]);
    }

    public function test_empty_register_returns_422(): void
    {
        $this->postJson('/api/v1/auth/register', [])
            ->assertStatus(422)->assertJsonPath('success', false)->assertJsonStructure(['errors' => ['email']]);
    }

    public function test_guest_and_player_cannot_write(): void
    {
        $this->postJson('/api/v1/role-cards', [])->assertUnauthorized();

        Sanctum::actingAs(User::factory()->create()->refresh());
        $this->postJson('/api/v1/role-cards', [])->assertForbidden();
    }

    public function test_admin_crud(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::Admin])->save();
        Sanctum::actingAs($admin);

        $id = $this->postJson('/api/v1/role-cards', ['code' => 'T-1', 'name' => 'Tes', 'ability' => 'Coba'])
            ->assertCreated()->json('data.id');

        $this->getJson("/api/v1/role-cards/$id")->assertOk()->assertJsonPath('data.name', 'Tes');
        $this->putJson("/api/v1/role-cards/$id", ['name' => 'Baru'])->assertOk()->assertJsonPath('data.name', 'Baru');
        $this->deleteJson("/api/v1/role-cards/$id")->assertOk();
        $this->getJson("/api/v1/role-cards/$id")->assertNotFound()->assertJsonPath('success', false);
    }

    public function test_guest_can_log_a_role_card_scan(): void
    {
        $role = RoleCard::create(['code' => 'T-2', 'name' => 'Tes', 'ability' => 'Coba']);

        $this->postJson('/api/v1/ar-marker-logs', ['role_card_id' => $role->id, 'marker_code' => 'T-2'])
            ->assertCreated()->assertJsonPath('data.user_id', null);
    }

    public function test_home_page_loads(): void
    {
        $this->withoutVite()->get('/')->assertOk()->assertSee('SPICE');
    }
}
