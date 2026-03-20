<?php

use Database\Seeders\RolesAndPermissionsSeeder;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('registration requires password with letters and numbers', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'onlyletters',
        'password_confirmation' => 'onlyletters',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure(['errors' => ['password']]);
});

test('registration requires password with minimum 8 characters', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'abc12',
        'password_confirmation' => 'abc12',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure(['errors' => ['password']]);
});

test('registration requires password confirmation', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure(['errors' => ['password']]);
});

test('registration accepts strong password', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'securePass1',
        'password_confirmation' => 'securePass1',
    ]);

    $response->assertStatus(201);
});
