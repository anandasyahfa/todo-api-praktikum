<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TodoIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login(): void
    {
        $response =$this->postJson('/api/register', [
            'name' => 'Ananda Syahfa Azzara',
            'email' => 'ananda@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['access_token', 'user']);

        $login =$this->postJson('/api/login', [
            'email' => 'ananda@example.com',
            'password' => 'password123',
        ]);

        $login->assertStatus(200)
              ->assertJsonStructure(['access_token']);
    }

    public function test_unauthenticated_user_cannot_access_todos(): void
    {
        $this->getJson('/api/todos')->assertStatus(401);
    }

    public function test_validation_fails_when_title_is_missing_or_too_short(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/todos', ['title' => 'ab'])
             ->assertStatus(422)
             ->assertJsonValidationErrors(['title']);
    }

    public function test_authenticated_user_can_perform_crud_on_own_todo(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // Create
        $create = $this->postJson('/api/todos', [ 'title' => 'Mengerjakan Laporan Praktikum API', 'description' => 'Push ke GitHub publik', ]);$create->assertStatus(201);
        $todoId =$create->json('data.id');

        // Read
        $this->getJson('/api/todos')
             ->assertStatus(200)
             ->assertJsonCount(1, 'data');

        // Update
        $this->putJson("/api/todos/{$todoId}", [
            'is_completed' => true,
        ])->assertStatus(200)
          ->assertJsonPath('data.is_completed', true);

        // Delete
        $this->deleteJson("/api/todos/{$todoId}")
             ->assertStatus(200);

        $this->assertDatabaseMissing('todos', ['id' =>$todoId]);
    }

    public function test_user_cannot_modify_or_delete_another_users_todo(): void
    {
        $owner = User::factory()->create();$intruder = User::factory()->create();
        $todo = Todo::factory()->create(['user_id' =>$owner->id]);

        Sanctum::actingAs($intruder);

        $this->getJson("/api/todos/{$todo->id}")->assertStatus(403);
        $this->putJson("/api/todos/{$todo->id}", ['title' => 'Hack'])->assertStatus(403);
        $this->deleteJson("/api/todos/{$todo->id}")->assertStatus(403);
    }
}
