<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\Demo\DemoUserSeeder;
use Database\Seeders\UserSeeder;

test('user can log in with normalized email and demo password', function () {
    $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);

    $user = User::create([
        'name' => 'Admin COFTRACE',
        'email' => 'admin@coftrace.test',
        'password' => 'Demo@12345',
        'role_id' => $role->id,
    ]);

    $response = $this->post('/login', [
        'email' => '  ADMIN@COFTRACE.TEST  ',
        'password' => 'Demo@12345',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('invalid credentials show the credentials error', function () {
    $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);

    User::create([
        'name' => 'Admin COFTRACE',
        'email' => 'admin@coftrace.test',
        'password' => 'Demo@12345',
        'role_id' => $role->id,
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => 'admin@coftrace.test',
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email', 'The provided credentials do not match our records.');
    $this->assertGuest();
});

test('legacy seeded account can log in with password', function () {
    Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);
    Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
    Role::firstOrCreate(['slug' => 'user'], ['name' => 'User']);
    Role::firstOrCreate(['slug' => 'collector'], ['name' => 'Collector']);

    $this->seed(UserSeeder::class);

    $response = $this->post('/login', [
        'email' => 'superadmin@gmail.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs(User::where('email', 'superadmin@gmail.com')->first());
});

test('super admin demo account can log in with demo password', function () {
    Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);

    $this->seed(DemoUserSeeder::class);

    $response = $this->post('/login', [
        'email' => 'superadmin@coftrace.test',
        'password' => 'Demo@12345',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs(User::where('email', 'superadmin@coftrace.test')->first());
});
