<?php

use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;

beforeEach(function () {
    app(SettingService::class)->clearCache();
});

function registrationPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Calon Pengguna',
        'email' => 'calon@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'terms' => '1',
    ], $overrides);
}

function existingFarmerGroup(array $overrides = []): FarmerGroup
{
    $farmerRole = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $leader = User::factory()->create(['role_id' => $farmerRole->id]);

    return FarmerGroup::create(array_merge([
        'name' => 'Kelompok Tani yang Sudah Ada',
        'leader_user_id' => $leader->id,
        'village' => 'Desa Uji',
        'district' => 'Kecamatan Uji',
        'status' => 'active',
    ], $overrides));
}

test('registration page only offers the allowed account types', function () {
    $response = $this->get('/register');

    $response->assertOk();
    $response->assertSee('Ketua Petani');
    $response->assertSee('Petani');
    $response->assertSee('Pembeli');
    $response->assertDontSee('Pengunjung');
});

test('registration page lists existing farmer groups for petani', function () {
    $group = existingFarmerGroup();

    $this->get('/register')->assertOk()->assertSee($group->name);
});

test('ketua petani and petani register with the same farmer role', function (string $roleType) {
    $payload = [
        'email' => "{$roleType}@example.test",
        'role' => $roleType,
    ];

    if ($roleType === 'ketua_petani') {
        $payload['group_name'] = 'Kelompok Baru ' . $roleType;
    } else {
        $payload['farmer_group_id'] = existingFarmerGroup()->id;
    }

    $response = $this->post('/register', registrationPayload($payload));

    $response->assertRedirect(route('dashboard'));

    $user = User::where('email', "{$roleType}@example.test")->firstOrFail();
    expect($user->role->slug)->toBe('farmer');
})->with(['ketua_petani', 'petani']);

test('ketua petani registration creates a group, becomes its leader and gets a profile', function () {
    $this->post('/register', registrationPayload([
        'email' => 'ketua@example.test',
        'role' => 'ketua_petani',
        'group_name' => 'Kelompok Tani Baru',
        'group_address' => 'Desa Baru, Aceh',
        'group_phone' => '081200011122',
    ]))->assertRedirect(route('dashboard'));

    $user = User::where('email', 'ketua@example.test')->firstOrFail();
    $group = FarmerGroup::where('name', 'Kelompok Tani Baru')->firstOrFail();
    $profile = FarmerProfile::where('user_id', $user->id)->firstOrFail();

    expect($group->leader_user_id)->toBe($user->id)
        ->and($group->phone)->toBe('081200011122')
        ->and($profile->farmer_group_id)->toBe($group->id)
        ->and($profile->nik)->toBeNull()
        ->and($profile->isLeader())->toBeTrue();
});

test('petani registration joins the selected group and gets a profile', function () {
    $group = existingFarmerGroup();

    $this->post('/register', registrationPayload([
        'email' => 'petani-baru@example.test',
        'role' => 'petani',
        'farmer_group_id' => $group->id,
    ]))->assertRedirect(route('dashboard'));

    $user = User::where('email', 'petani-baru@example.test')->firstOrFail();
    $profile = FarmerProfile::where('user_id', $user->id)->firstOrFail();

    expect($profile->farmer_group_id)->toBe($group->id)
        ->and($profile->isLeader())->toBeFalse()
        ->and($group->fresh()->leader_user_id)->not->toBe($user->id);
});

test('petani registration requires an existing active group', function () {
    $inactive = existingFarmerGroup(['name' => 'Kelompok Nonaktif', 'status' => 'inactive']);

    $this->from('/register')->post('/register', registrationPayload([
        'email' => 'tanpa-kelompok@example.test',
        'role' => 'petani',
    ]))->assertRedirect('/register')->assertSessionHasErrors('farmer_group_id');

    $this->from('/register')->post('/register', registrationPayload([
        'email' => 'kelompok-nonaktif@example.test',
        'role' => 'petani',
        'farmer_group_id' => $inactive->id,
    ]))->assertRedirect('/register')->assertSessionHasErrors('farmer_group_id');

    expect(User::whereIn('email', ['tanpa-kelompok@example.test', 'kelompok-nonaktif@example.test'])->exists())
        ->toBeFalse();
});

test('ketua petani registration requires a group name', function () {
    $this->from('/register')->post('/register', registrationPayload([
        'email' => 'ketua-tanpa-nama@example.test',
        'role' => 'ketua_petani',
    ]))->assertRedirect('/register')->assertSessionHasErrors('group_name');

    expect(User::where('email', 'ketua-tanpa-nama@example.test')->exists())->toBeFalse();
});

test('pembeli registration creates and uses the buyer role', function () {
    $response = $this->post('/register', registrationPayload([
        'email' => 'pembeli@example.test',
        'role' => 'pembeli',
    ]));

    $response->assertRedirect(route('dashboard'));

    $buyerRole = Role::where('slug', 'buyer')->first();
    expect($buyerRole)->not->toBeNull();
    expect($buyerRole->name)->toBe('Pembeli');

    $user = User::where('email', 'pembeli@example.test')->firstOrFail();
    expect($user->role_id)->toBe($buyerRole->id);

    // Pembeli tidak memiliki profil petani maupun kelompok.
    expect(FarmerProfile::where('user_id', $user->id)->exists())->toBeFalse()
        ->and(FarmerGroup::count())->toBe(0);

    $this->get(route('dashboard'))->assertOk();
});

test('registration rejects role injection outside the allowed list', function (string $forbiddenRole) {
    $response = $this->from('/register')->post('/register', registrationPayload([
        'email' => 'intruder@example.test',
        'role' => $forbiddenRole,
    ]));

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors('role');
    expect(User::where('email', 'intruder@example.test')->exists())->toBeFalse();
})->with(['admin', 'super-admin', 'visitor', 'user']);

test('registration requires a role selection', function () {
    $response = $this->from('/register')->post('/register', registrationPayload([
        'email' => 'norole@example.test',
    ]));

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors('role');
    expect(User::where('email', 'norole@example.test')->exists())->toBeFalse();
});

test('registration is blocked when disabled in settings', function () {
    Setting::create([
        'key' => 'allow_registration',
        'value' => '0',
        'group' => 'system',
        'type' => 'boolean',
        'label' => 'Izinkan Registrasi Baru',
    ]);
    app(SettingService::class)->clearCache();

    $this->get('/register')->assertRedirect(route('login'));

    $response = $this->post('/register', registrationPayload([
        'email' => 'closed@example.test',
        'role' => 'petani',
    ]));

    $response->assertRedirect(route('login'));
    expect(User::where('email', 'closed@example.test')->exists())->toBeFalse();
});
