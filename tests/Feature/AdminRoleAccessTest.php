<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('allows superusers to manage browser settings but not users', function () {
    $superuser = User::factory()->create([
        'role' => 'superuser',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($superuser)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Browser Settings')
        ->assertDontSee('User Management')
        ->assertDontSee('Create User');

    $this->get(route('admin.link'))->assertOk();
    $this->get(route('admin.link.list'))->assertOk();
    $this->get(route('admin.slider'))->assertOk();
    $this->get(route('admin.slider.list'))->assertOk();
    $this->get(route('admin.forms.index'))->assertOk();
    $this->post(route('admin.store.link'), [
        'name' => 'Superuser-managed link',
        'path' => 'https://example.test/superuser-managed',
    ])->assertOk()->assertJson(['status' => 'success']);
    $this->assertDatabaseHas('links', ['name' => 'Superuser-managed link']);

    $this->get(route('admin.userIndex'))->assertForbidden();
    $this->get(route('admin.allUsers'))->assertForbidden();
    $this->post(route('admin.userCreate'))->assertForbidden();
});

it('keeps browser settings and user management available to admins', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Browser Settings')
        ->assertSee('User Management')
        ->assertSee('Create User')
        ->assertDontSee('dark-mode-icon', false)
        ->assertDontSee('id="lightmode"', false)
        ->assertDontSee('id="darkmode"', false);

    $this->get(route('admin.link'))->assertOk();
    $this->get(route('admin.slider'))->assertOk();
    $this->get(route('admin.forms.index'))->assertOk();
    $this->get(route('admin.userIndex'))->assertOk();
    $this->get(route('admin.allUsers'))
        ->assertOk()
        ->assertDontSee('id="lightmode"', false)
        ->assertDontSee('id="darkmode"', false);
});

it('allows superusers to update only their own profile and password', function () {
    $superuser = User::factory()->create([
        'role' => 'superuser',
        'email_verified_at' => now(),
    ]);

    $this->actingAs($superuser)
        ->get(route('admin.Profile'))
        ->assertOk()
        ->assertSee('Profile Settings');

    $this->patch(route('admin.updateProfile'), [
        'first_name' => 'Updated Superuser',
        'last_name' => 'Staff',
        'username' => 'updated-superuser',
        'job_title' => 'Portal Manager',
        'phone' => '123456789',
        'azbid' => 'AZ123',
        'bio' => 'Profile details',
        'role' => 'admin',
        'status' => '0',
    ])->assertRedirect(route('admin.Profile'));

    $superuser->refresh();
    $this->assertSame('Updated Superuser', $superuser->first_name);
    $this->assertSame('superuser', $superuser->role);
    $this->assertSame('1', (string) $superuser->status);

    $this->get(route('admin.change-password'))->assertOk();
    $this->post(route('admin.updatepassword'), [
        'current_password' => 'password',
        'password' => 'new-secure-password',
        'password_confirmation' => 'new-secure-password',
    ])->assertSessionHas('success', 'Password changed successfully!');

    $this->assertTrue(Hash::check('new-secure-password', $superuser->fresh()->password));
});
