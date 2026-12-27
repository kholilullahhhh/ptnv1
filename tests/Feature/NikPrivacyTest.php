<?php

use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

const NIK_FULL = '3276010101900001';
const NIK_MASKED = '********0001';

function nikPrivacyUser(string $roleSlug): User
{
    $role = Role::firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);

    return User::factory()->create(['role_id' => $role->id]);
}

function grantFarmersIndexRead(string $roleSlug): void
{
    $role = Role::firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);
    $menu = Menu::firstOrCreate(['slug' => 'farmers.index'], [
        'name' => 'Data Petani',
        'path' => 'farmers',
        'order_no' => 3,
    ]);

    DB::table('role_menu')->updateOrInsert(
        ['role_id' => $role->id, 'menu_id' => $menu->id],
        [
            'can_create' => false,
            'can_read' => true,
            'can_update' => false,
            'can_delete' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );
}

beforeEach(function () {
    $this->owner = nikPrivacyUser('farmer');
    $this->other = nikPrivacyUser('farmer');
    $this->group = FarmerGroup::create([
        'name' => 'Kelompok Privasi NIK',
        'leader_user_id' => $this->owner->id,
        'status' => 'active',
    ]);
    $this->profile = FarmerProfile::create([
        'user_id' => $this->owner->id,
        'farmer_group_id' => $this->group->id,
        'nik' => NIK_FULL,
        'phone' => '081200000001',
        'joined_at' => now()->toDateString(),
    ]);
    FarmerProfile::create([
        'user_id' => $this->other->id,
        'farmer_group_id' => $this->group->id,
        'nik' => '3276010101900002',
        'phone' => '081200000002',
        'joined_at' => now()->toDateString(),
    ]);
});

test('displayNik only reveals full NIK to its owner', function () {
    $admin = nikPrivacyUser('admin');

    $this->actingAs($this->owner);
    expect($this->profile->displayNik())->toBe(NIK_FULL)
        ->and($this->profile->nik_display)->toBe(NIK_FULL);

    $this->actingAs($this->other);
    expect($this->profile->displayNik())->toBe(NIK_MASKED);

    $this->actingAs($admin);
    expect($this->profile->displayNik())->toBe(NIK_MASKED);

    auth()->logout();
    expect($this->profile->displayNik())->toBe(NIK_MASKED);
});

test('farmers index masks other farmers NIK in the list', function () {
    grantFarmersIndexRead('farmer');
    $this->withoutVite();

    $response = $this->actingAs($this->other)->get(route('farmers.index'));

    $response->assertOk()
        ->assertDontSee(NIK_FULL)
        ->assertSee(NIK_MASKED)
        // NIK milik sendiri tetap terlihat penuh.
        ->assertSee('3276010101900002');
});

test('farmers API masks NIK unless requester is the owner', function () {
    $token = auth('api')->claims(['client' => 'web'])->login($this->other);

    $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
        ->getJson('/api/v1/web/farmers');

    $response->assertOk()->assertDontSee(NIK_FULL);
    expect($response->getContent())->toContain(NIK_MASKED);
});
