<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('model not found returns 404 with json envelope', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin, 'sanctum')
        ->getJson('/api/v1/users/99999');

    $response->assertStatus(404)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Resource not found');
});

test('validation error returns 422 with field errors', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => '',
        'email' => 'bad',
        'password' => 'x',
    ]);

    $response->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Validation failed')
        ->assertJsonStructure(['errors' => ['name', 'email', 'password']]);
});

test('unauthenticated request returns 401 with json envelope', function () {
    $response = $this->getJson('/api/v1/auth/me');

    $response->assertStatus(401)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Unauthenticated');
});

test('unauthorized request returns 403 with json envelope', function () {
    $viewer = User::factory()->create();
    $viewer->assignRole('viewer');

    $response = $this->actingAs($viewer, 'sanctum')
        ->postJson('/api/v1/users', [
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'password123',
        ]);

    $response->assertStatus(403)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Forbidden');
});
