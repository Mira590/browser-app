<?php

use App\Models\User;

it('creates users without requiring a department', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.userIndex'))
        ->assertOk()
        ->assertDontSee('name="department_id"', false)
        ->assertDontSee('Select Department');

    $this->actingAs($admin)
        ->post(route('admin.userCreate'), [
            'first_name' => 'New User',
            'email' => 'new-user@example.test',
            'job_title' => 'Analyst',
            'username' => 'newuser',
            'role' => 'user',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertSessionHas('success', 'User Created Successfully!');

    $this->assertDatabaseHas('users', [
        'email' => 'new-user@example.test',
        'department_id' => null,
    ]);
});
