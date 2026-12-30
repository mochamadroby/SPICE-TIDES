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

    public function test_guest_can_send_pre_order_but_not_set_status(): void
    {
        $this->postJson('/api/v1/pre-orders', ['name' => 'Raka', 'email' => 'raka@example.com', 'quantity' => 2])
            ->assertCreated()->assertJsonPath('data.status', 'baru');

        $this->postJson('/api/v1/pre-orders', ['name' => 'Raka', 'email' => 'raka@example.com', 'quantity' => 1, 'status' => 'selesai'])
            ->assertStatus(422)->assertJsonStructure(['errors' => ['status']]);

        $this->postJson('/api/v1/pre-orders', [])->assertStatus(422)->assertJsonStructure(['errors' => ['name', 'email', 'quantity']]);
    }

    public function test_only_admin_can_read_and_update_pre_orders(): void
    {
        $id = $this->postJson('/api/v1/pre-orders', ['name' => 'Dinda', 'email' => 'dinda@example.com', 'quantity' => 1])->json('data.id');

        $this->getJson('/api/v1/pre-orders')->assertUnauthorized();
        Sanctum::actingAs(User::factory()->create()->refresh());
        $this->getJson('/api/v1/pre-orders')->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::Admin])->save();
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/pre-orders')->assertOk()->assertJsonPath('meta.total', 1);
        $this->patchJson("/api/v1/pre-orders/$id", ['status' => 'diproses'])->assertOk()->assertJsonPath('data.status', 'diproses');
        $this->patchJson("/api/v1/pre-orders/$id", ['status' => 'hilang'])->assertStatus(422);
        $this->deleteJson("/api/v1/pre-orders/$id")->assertOk();
        $this->getJson("/api/v1/pre-orders/$id")->assertNotFound();
    }

    public function test_player_score_is_saved_for_token_owner_and_shown_on_leaderboard(): void
    {
        $this->postJson('/api/v1/scores', ['points' => 20])->assertUnauthorized();

        $player = User::factory()->create(['name' => 'Fajar'])->refresh();
        $other = User::factory()->create();
        Sanctum::actingAs($player);

        $this->postJson('/api/v1/scores', ['points' => 42, 'user_id' => $other->id])
            ->assertCreated()->assertJsonPath('data.user_id', $player->id)->assertJsonPath('data.player', 'Fajar');
        $this->postJson('/api/v1/scores', ['points' => 99])->assertStatus(422);
        $this->getJson('/api/v1/scores')->assertForbidden();

        $this->getJson('/api/v1/leaderboard')->assertOk()->assertJsonPath('data.0.points', 42);
    }

    public function test_obstacles_are_public_and_admin_can_edit(): void
    {
        $this->getJson('/api/v1/obstacles')->assertOk()->assertJsonPath('data.0.name', 'Badai');
        $this->putJson('/api/v1/obstacles/1', ['face' => 1, 'name' => 'Badai', 'counter' => 'Tes'])->assertUnauthorized();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::Admin])->save();
        Sanctum::actingAs($admin);

        $this->putJson('/api/v1/obstacles/1', ['face' => 1, 'name' => 'Badai Besar', 'counter' => 'Layar Cadangan'])
            ->assertOk()->assertJsonPath('data.name', 'Badai Besar');
        $this->putJson('/api/v1/obstacles/1', ['face' => 2, 'name' => 'X', 'counter' => 'Y'])->assertStatus(422);
    }
}
