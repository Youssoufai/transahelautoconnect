<?php

use App\Models\User;

it('blocks staff users from accessing admin user management', function () {
    $staff = User::factory()->create([
        'role' => 'staff',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($staff);

    $response = $this->get('/users');

    $response->assertForbidden();
});

it('allows super admins to access admin user management', function () {
    $superAdmin = User::factory()->create([
        'role' => 'super_admin',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($superAdmin);

    $response = $this->get('/users');

    $response->assertOk();
});
