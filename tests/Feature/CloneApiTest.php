<?php

use App\Models\CoffeeCommodity;
use App\Models\CoffeeVariety;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CoffeeMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeMasterSeeder::class);
});

test('clone list and options are public read-only (no unauthenticated error)', function () {
    $this->getJson('/api/v1/web/clones')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonFragment(['klon' => 'Kartika', 'name' => 'Kartika'])
        ->assertJsonFragment(['klon' => 'Robusta Lokal']);

    $this->getJson('/api/v1/web/clones/options')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.commodities.0.name', 'Robusta');

    // Legacy varieties read endpoints juga publik.
    $this->getJson('/api/v1/web/varieties')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonFragment(['klon' => 'Kartika']);
});

test('clone write endpoints still require web JWT', function () {
    $this->postJson('/api/v1/web/clones', ['commodity_id' => 1, 'klon' => 'Baru'])
        ->assertStatus(401)
        ->assertJsonPath('success', false);
});

test('web JWT can create update and delete a clone', function () {
    $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
    $admin = User::factory()->create(['role_id' => $role->id]);
    $commodity = CoffeeCommodity::where('slug', 'robusta')->firstOrFail();

    $token = auth('api')->claims(['client' => 'web'])->login($admin);
    $headers = ['Authorization' => 'Bearer '.$token];

    $this->withHeaders($headers)
        ->postJson('/api/v1/web/clones', ['commodity_id' => $commodity->id, 'klon' => 'Klone Uji Baru'])
        ->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.klon', 'Klone Uji Baru');

    $clone = CoffeeVariety::where('klon', 'Klone Uji Baru')->firstOrFail();

    $this->withHeaders($headers)
        ->putJson("/api/v1/web/clones/{$clone->id}", ['commodity_id' => $commodity->id, 'klon' => 'Klone Uji Revisi'])
        ->assertOk()
        ->assertJsonPath('data.klon', 'Klone Uji Revisi');

    $this->withHeaders($headers)
        ->deleteJson("/api/v1/web/clones/{$clone->id}")
        ->assertOk()
        ->assertJsonPath('success', true);

    $this->assertDatabaseMissing('clones', ['id' => $clone->id]);
});
