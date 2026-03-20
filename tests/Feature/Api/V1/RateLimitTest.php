<?php

test('auth endpoints are rate limited to 5 per minute', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/auth/login', [
            'email' => "user{$i}@example.com",
            'password' => 'password123',
        ]);
    }

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'user@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(429);
});
