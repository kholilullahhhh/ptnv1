<?php

use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function farmerGroupAdmin(): User
{
    $role = Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);

    return User::factory()->create(['role_id' => $role->id]);
}

function farmerRoleUser(): User
{
    $role = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);

    return User::factory()->create(['role_id' => $role->id]);
}

function grantFarmerGroupMenu(string $roleSlug, array $flags = [true, true, true, true]): Role
{
    $role = Role::firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);
    $menu = Menu::firstOrCreate(['slug' => 'farmer-groups.index'], [
        'name' => 'Kelompok Petani',
        'path' => 'farmer-groups',
        'order_no' => 2,
    ]);

    DB::table('role_menu')->updateOrInsert(
        ['role_id' => $role->id, 'menu_id' => $menu->id],
        [
            'can_create' => $flags[0],
            'can_read' => $flags[1],
            'can_update' => $flags[2],
            'can_delete' => $flags[3],
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    return $role;
}

test('guests cannot access farmer groups', function () {
    $this->get(route('farmer-groups.index'))->assertRedirect(route('login'));
});

test('admin can create a farmer group and its leader becomes a member', function () {
    $admin = farmerGroupAdmin();
    $leader = farmerRoleUser();

    $this->actingAs($admin)
        ->post(route('farmer-groups.store'), [
            'name' => 'Kelompok Tani Sejahtera',
            'leader_user_id' => $leader->id,
            'village' => 'Desa Makmur',
            'district' => 'Aceh Tengah',
            'status' => 'active',
        ])
        ->assertRedirect(route('farmer-groups.index'));

    $group = FarmerGroup::where('name', 'Kelompok Tani Sejahtera')->firstOrFail();
    $profile = FarmerProfile::where('user_id', $leader->id)->firstOrFail();

    expect($group->leader_user_id)->toBe($leader->id)
        ->and($profile->farmer_group_id)->toBe($group->id)
        ->and($profile->isLeader())->toBeTrue();
});

test('farmer group leader must be a farmer role user', function () {
    $admin = farmerGroupAdmin();
    $kelompokRole = Role::firstOrCreate(['slug' => 'kelompok'], ['name' => 'Kelompok']);
    $wrongUser = User::factory()->create(['role_id' => $kelompokRole->id]);

    $this->actingAs($admin)
        ->post(route('farmer-groups.store'), [
            'name' => 'Kelompok Salah Ketua',
            'leader_user_id' => $wrongUser->id,
            'status' => 'active',
        ])
        ->assertSessionHasErrors('leader_user_id');

    expect(FarmerGroup::where('name', 'Kelompok Salah Ketua')->exists())->toBeFalse();
});

test('a farmer can only lead one group', function () {
    $admin = farmerGroupAdmin();
    $leader = farmerRoleUser();

    $this->actingAs($admin)->post(route('farmer-groups.store'), [
        'name' => 'Kelompok Pertama',
        'leader_user_id' => $leader->id,
        'status' => 'active',
    ])->assertRedirect(route('farmer-groups.index'));

    $this->actingAs($admin)->post(route('farmer-groups.store'), [
        'name' => 'Kelompok Kedua',
        'leader_user_id' => $leader->id,
        'status' => 'active',
    ])->assertSessionHasErrors('leader_user_id');

    expect(FarmerGroup::count())->toBe(1);
});

test('updating the leader moves them into the group', function () {
    $admin = farmerGroupAdmin();
    $oldLeader = farmerRoleUser();
    $newLeader = farmerRoleUser();

    $group = FarmerGroup::create([
        'name' => 'Kelompok Ganti Ketua',
        'leader_user_id' => $oldLeader->id,
        'status' => 'active',
    ]);

    $this->actingAs($admin)->put(route('farmer-groups.update', $group->id), [
        'name' => 'Kelompok Ganti Ketua',
        'leader_user_id' => $newLeader->id,
        'status' => 'active',
    ])->assertRedirect(route('farmer-groups.index'));

    $group->refresh();

    expect($group->leader_user_id)->toBe($newLeader->id)
        ->and(FarmerProfile::where('user_id', $newLeader->id)->first()?->farmer_group_id)->toBe($group->id)
        ->and(FarmerProfile::where('user_id', $oldLeader->id)->exists())->toBeFalse();
});

test('a group with members cannot be deleted', function () {
    $admin = farmerGroupAdmin();
    $leader = farmerRoleUser();

    $this->actingAs($admin)->post(route('farmer-groups.store'), [
        'name' => 'Kelompok Beranggota',
        'leader_user_id' => $leader->id,
        'status' => 'active',
    ]);

    $group = FarmerGroup::where('name', 'Kelompok Beranggota')->firstOrFail();

    $this->actingAs($admin)
        ->from(route('farmer-groups.index'))
        ->delete(route('farmer-groups.destroy', $group->id))
        ->assertRedirect(route('farmer-groups.index'))
        ->assertSessionHas('error');

    expect(FarmerGroup::whereKey($group->id)->exists())->toBeTrue();
});

test('an empty group can be deleted', function () {
    $admin = farmerGroupAdmin();
    $leader = farmerRoleUser();

    $group = FarmerGroup::create([
        'name' => 'Kelompok Kosong',
        'leader_user_id' => $leader->id,
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->delete(route('farmer-groups.destroy', $group->id))
        ->assertRedirect(route('farmer-groups.index'));

    expect(FarmerGroup::withTrashed()->whereKey($group->id)->first()->trashed())->toBeTrue();
});

test('index lists groups with leader and member count', function () {
    $admin = farmerGroupAdmin();
    $leader = farmerRoleUser();

    $this->actingAs($admin)->post(route('farmer-groups.store'), [
        'name' => 'Kelompok Tampil',
        'leader_user_id' => $leader->id,
        'status' => 'active',
    ]);

    $this->actingAs($admin)->get(route('farmer-groups.index'))
        ->assertOk()
        ->assertSee('Kelompok Tampil')
        ->assertSee($leader->name)
        ->assertSee('1 petani');
});

test('farmer with read grant can list groups but not create them', function () {
    $role = grantFarmerGroupMenu('farmer', [false, true, false, false]);
    $user = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($user)->get(route('farmer-groups.index'))->assertOk();
    $this->actingAs($user)->get(route('farmer-groups.create'))->assertStatus(403);
});

test('admin can view group detail with its member list', function () {
    $admin = farmerGroupAdmin();
    $leader = farmerRoleUser();
    $member = farmerRoleUser();

    $this->actingAs($admin)->post(route('farmer-groups.store'), [
        'name' => 'Kelompok Detail',
        'leader_user_id' => $leader->id,
        'village' => 'Desa Detail',
        'district' => 'Kabupaten Tanggamus, Lampung',
        'status' => 'active',
    ])->assertRedirect(route('farmer-groups.index'));

    $group = FarmerGroup::where('name', 'Kelompok Detail')->firstOrFail();
    FarmerProfile::create([
        'user_id' => $member->id,
        'farmer_group_id' => $group->id,
        'nik' => '3276000000000099',
        'phone' => '081200000099',
        'joined_at' => now()->toDateString(),
    ]);

    $this->withoutVite();

    $this->actingAs($admin)
        ->get(route('farmer-groups.show', $group->id))
        ->assertOk()
        ->assertSee('Anggota Kelompok')
        ->assertSee($leader->name)
        ->assertSee($member->name)
        ->assertSee('Ketua');
});

test('farmer only sees members of their own group', function () {
    $farmerRole = grantFarmerGroupMenu('farmer', [false, true, false, false]);

    $farmersMenu = Menu::firstOrCreate(['slug' => 'farmers.index'], [
        'name' => 'Data Petani',
        'path' => 'farmers',
        'order_no' => 3,
    ]);
    DB::table('role_menu')->updateOrInsert(
        ['role_id' => $farmerRole->id, 'menu_id' => $farmersMenu->id],
        [
            'can_create' => false,
            'can_read' => true,
            'can_update' => false,
            'can_delete' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    $leaderA = User::factory()->create(['role_id' => $farmerRole->id]);
    $memberA = User::factory()->create(['role_id' => $farmerRole->id]);
    $leaderB = User::factory()->create(['role_id' => $farmerRole->id]);
    $memberB = User::factory()->create(['role_id' => $farmerRole->id]);

    $groupA = FarmerGroup::create([
        'name' => 'Kelompok Saya',
        'leader_user_id' => $leaderA->id,
        'status' => 'active',
    ]);
    $groupB = FarmerGroup::create([
        'name' => 'Kelompok Lain',
        'leader_user_id' => $leaderB->id,
        'status' => 'active',
    ]);

    foreach ([[$leaderA, $groupA, '3276000000000001'], [$memberA, $groupA, '3276000000000002'], [$leaderB, $groupB, '3276000000000003'], [$memberB, $groupB, '3276000000000004']] as [$user, $group, $nik]) {
        FarmerProfile::create([
            'user_id' => $user->id,
            'farmer_group_id' => $group->id,
            'nik' => $nik,
            'joined_at' => now()->toDateString(),
        ]);
    }

    $this->withoutVite();

    // Daftar petani: hanya anggota kelompok sendiri.
    $this->actingAs($leaderA)
        ->get(route('farmers.index'))
        ->assertOk()
        ->assertSee($memberA->name)
        ->assertDontSee($memberB->name);

    // Daftar kelompok: hanya kelompok sendiri.
    $this->actingAs($leaderA)
        ->get(route('farmer-groups.index'))
        ->assertOk()
        ->assertSee('Kelompok Saya')
        ->assertDontSee('Kelompok Lain');

    // Detail kelompok lain ditolak; kelompok sendiri boleh.
    $this->actingAs($leaderA)
        ->get(route('farmer-groups.show', $groupB->id))
        ->assertForbidden();

    $this->actingAs($leaderA)
        ->get(route('farmer-groups.show', $groupA->id))
        ->assertOk()
        ->assertSee($memberA->name);
});
