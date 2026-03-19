<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('admin can list users', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    User::factory()->count(3)->create();

    $response = $this->actingAs($admin, 'sanctum')
        ->getJson('/api/v1/users');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data',
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
});

test('viewer can list users', function () {
    $viewer = User::factory()->create();
    $viewer->assignRole('viewer');

    $response = $this->actingAs($viewer, 'sanctum')
        ->getJson('/api/v1/users');

    $response->assertOk();
});

test('editor can view a specific user', function () {
    $editor = User::factory()->create();
    $editor->assignRole('editor');

    $user = User::factory()->create();

    $response = $this->actingAs($editor, 'sanctum')
        ->getJson("/api/v1/users/{$user->id}");

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $user->id);
});

test('viewer cannot view a specific user', function () {
    $viewer = User::factory()->create();
    $viewer->assignRole('viewer');

    $user = User::factory()->create();

    $response = $this->actingAs($viewer, 'sanctum')
        ->getJson("/api/v1/users/{$user->id}");

    $response->assertStatus(403);
});

test('admin can create a user', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/v1/users', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
            'role' => 'editor',
        ]);

    $response->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.email', 'new@example.com');

    $this->assertDatabaseHas('users', ['email' => 'new@example.com']);
});

test('viewer cannot create a user', function () {
    $viewer = User::factory()->create();
    $viewer->assignRole('viewer');

    $response = $this->actingAs($viewer, 'sanctum')
        ->postJson('/api/v1/users', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password123',
        ]);

    $response->assertStatus(403);
});

test('admin can update a user', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $user = User::factory()->create();

    $response = $this->actingAs($admin, 'sanctum')
        ->putJson("/api/v1/users/{$user->id}", [
            'name' => 'Updated Name',
        ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'Updated Name');
});

test('admin can delete a user', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $user = User::factory()->create();

    $response = $this->actingAs($admin, 'sanctum')
        ->deleteJson("/api/v1/users/{$user->id}");

    $response->assertOk()
        ->assertJsonPath('message', 'User deleted');

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

test('editor cannot delete a user', function () {
    $editor = User::factory()->create();
    $editor->assignRole('editor');

    $user = User::factory()->create();

    $response = $this->actingAs($editor, 'sanctum')
        ->deleteJson("/api/v1/users/{$user->id}");

    $response->assertStatus(403);
});

test('unauthenticated user cannot access user endpoints', function () {
    $this->getJson('/api/v1/users')->assertStatus(401);
    $this->postJson('/api/v1/users')->assertStatus(401);
    $this->getJson('/api/v1/users/1')->assertStatus(401);
    $this->putJson('/api/v1/users/1')->assertStatus(401);
    $this->deleteJson('/api/v1/users/1')->assertStatus(401);
});

test('create user fails with invalid data', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/v1/users', [
            'name' => '',
            'email' => 'not-email',
        ]);

    $response->assertStatus(422);
});

test('paginated user list includes meta', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    User::factory()->count(25)->create();

    $response = $this->actingAs($admin, 'sanctum')
        ->getJson('/api/v1/users');

    $response->assertOk()
        ->assertJsonPath('meta.per_page', 20)
        ->assertJsonPath('meta.total', 26);
});
