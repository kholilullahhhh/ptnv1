<?php

use App\Models\Menu;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Buat role + menu + grant agar lolos middleware check.permission.
 */
function grantMenu(string $roleSlug, string $menuSlug, array $flags = [true, true, true, true]): Role
{
    $role = Role::firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);

    $menu = Menu::firstOrCreate(['slug' => $menuSlug], [
        'name' => strtoupper($menuSlug),
        'path' => explode('.', $menuSlug)[0],
        'order_no' => 1,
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

function makeUserWithRole(string $roleSlug): User
{
    $role = Role::firstOrCreate(['slug' => $roleSlug], ['name' => ucfirst($roleSlug)]);

    return User::factory()->create(['role_id' => $role->id]);
}

// ---------------------------------------------------------------------------
// Akses & RBAC
// ---------------------------------------------------------------------------

test('guest cannot access master data pages', function () {
    $this->get('/commodities')->assertRedirect(route('login'));
    $this->get('/organizations')->assertRedirect(route('login'));
});

test('super-admin can access master data pages', function () {
    $admin = makeUserWithRole('super-admin');

    $this->actingAs($admin)->get('/organizations')->assertOk();
    $this->actingAs($admin)->get('/farmers')->assertOk();
    $this->actingAs($admin)->get('/commodities')->assertOk();
    $this->actingAs($admin)->get('/varieties')->assertOk();
    $this->actingAs($admin)->get('/grades')->assertOk();
});

test('role without grant receives 403 on master data page', function () {
    $farmer = makeUserWithRole('farmer');

    $this->actingAs($farmer)->get('/commodities')->assertStatus(403);
    $this->actingAs($farmer)->get('/organizations')->assertStatus(403);
});

test('role with read grant can access but not granted actions denied', function () {
    $farmer = grantMenu('farmer', 'commodities.index', [false, true, false, false]);
    $user = User::factory()->create(['role_id' => $farmer->id]);

    // Read (index) diizinkan
    $this->actingAs($user)->get('/commodities')->assertOk();

    // Create ditolak (grant hanya read)
    $this->actingAs($user)->get('/commodities/create')->assertStatus(403);
});

test('farmer with create grant can open commodity form', function () {
    $farmer = grantMenu('farmer', 'commodities.index', [true, true, false, false]);
    $user = User::factory()->create(['role_id' => $farmer->id]);

    $this->actingAs($user)->get('/commodities/create')->assertOk();
});

// ---------------------------------------------------------------------------
// Komoditas
// ---------------------------------------------------------------------------

test('admin can create a commodity with auto slug', function () {
    $admin = makeUserWithRole('super-admin');

    $this->actingAs($admin)
        ->post('/commodities', [
            'name' => 'Excelsa',
            'description' => 'Kopi excelsa',
            'is_active' => 1,
        ])
        ->assertRedirect(route('commodities.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('coffee_commodities', [
        'name' => 'Excelsa',
        'slug' => 'excelsa',
        'is_active' => 1,
    ]);
});

test('commodity name cannot be duplicated', function () {
    $admin = makeUserWithRole('super-admin');

    \App\Models\CoffeeCommodity::create(['name' => 'Arabica']);

    // Slug di-derive dari nama, jadi duplikasi nama terdeteksi lewat slug
    $this->actingAs($admin)
        ->post('/commodities', ['name' => 'Arabica'])
        ->assertSessionHasErrors('slug');
});

test('admin can update and delete a commodity', function () {
    $admin = makeUserWithRole('super-admin');
    $commodity = \App\Models\CoffeeCommodity::create(['name' => 'Liberica']);

    $this->actingAs($admin)
        ->put("/commodities/{$commodity->id}", ['name' => 'Liberica Baru'])
        ->assertRedirect(route('commodities.index'));

    $this->assertDatabaseHas('coffee_commodities', ['id' => $commodity->id, 'name' => 'Liberica Baru']);

    $this->actingAs($admin)
        ->delete("/commodities/{$commodity->id}")
        ->assertRedirect(route('commodities.index'));

    $this->assertDatabaseMissing('coffee_commodities', ['id' => $commodity->id]);
});

// ---------------------------------------------------------------------------
// Varietas & Grade
// ---------------------------------------------------------------------------

test('variety slug is unique per commodity', function () {
    $admin = makeUserWithRole('super-admin');
    $a1 = \App\Models\CoffeeCommodity::create(['name' => 'Arabica']);
    $a2 = \App\Models\CoffeeCommodity::create(['name' => 'Robusta']);

    \App\Models\CoffeeVariety::create([
        'commodity_id' => $a1->id,
        'name' => 'Gayo',
    ]);

    // Slug sama pada komoditas berbeda → boleh
    $this->actingAs($admin)
        ->post('/varieties', ['commodity_id' => $a2->id, 'name' => 'Gayo'])
        ->assertRedirect(route('varieties.index'));

    // Slug sama pada komoditas sama → ditolak
    $this->actingAs($admin)
        ->post('/varieties', ['commodity_id' => $a1->id, 'name' => 'Gayo'])
        ->assertSessionHasErrors('slug');
});

test('grade code is unique per commodity', function () {
    $admin = makeUserWithRole('super-admin');
    $commodity = \App\Models\CoffeeCommodity::create(['name' => 'Arabica']);

    $this->actingAs($admin)
        ->post('/grades', ['commodity_id' => $commodity->id, 'code' => 'A', 'name' => 'Grade A'])
        ->assertRedirect(route('grades.index'));

    $this->actingAs($admin)
        ->post('/grades', ['commodity_id' => $commodity->id, 'code' => 'A', 'name' => 'Duplikat'])
        ->assertSessionHasErrors('code');
});

test('grade max score cannot be lower than min score', function () {
    $admin = makeUserWithRole('super-admin');
    $commodity = \App\Models\CoffeeCommodity::create(['name' => 'Arabica']);

    $this->actingAs($admin)
        ->post('/grades', [
            'commodity_id' => $commodity->id,
            'code' => 'B',
            'name' => 'Grade B',
            'min_score' => 80,
            'max_score' => 70,
        ])
        ->assertSessionHasErrors('max_score');
});

// ---------------------------------------------------------------------------
// Profil Petani
// ---------------------------------------------------------------------------

test('farmer profile can only be created for farmer role users', function () {
    $admin = makeUserWithRole('super-admin');
    $farmerRole = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $pengepulRole = Role::firstOrCreate(['slug' => 'pengepul'], ['name' => 'Pengepul']);
    $wrongUser = User::factory()->create(['role_id' => $pengepulRole->id]);
    $rightUser = User::factory()->create(['role_id' => $farmerRole->id]);

    $this->actingAs($admin)
        ->post('/farmers', ['user_id' => $wrongUser->id, 'nik' => '3273010101900001'])
        ->assertSessionHasErrors('user_id');

    $this->actingAs($admin)
        ->post('/farmers', ['user_id' => $rightUser->id, 'nik' => '3273010101900001'])
        ->assertRedirect(route('farmers.index'));

    $this->assertDatabaseHas('farmer_profiles', [
        'user_id' => $rightUser->id,
        'nik' => '3273010101900001',
        'is_complete' => 0,
    ]);
});

test('farmer profile completeness is computed from required fields', function () {
    $admin = makeUserWithRole('super-admin');
    $farmerRole = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $user = User::factory()->create(['role_id' => $farmerRole->id]);

    $this->actingAs($admin)
        ->post('/farmers', [
            'user_id' => $user->id,
            'nik' => '3273010101900002',
            'birth_date' => '1990-01-01',
            'address' => 'Jl. Kopi No. 1',
            'phone' => '08123456789',
        ])
        ->assertRedirect(route('farmers.index'));

    $this->assertDatabaseHas('farmer_profiles', [
        'user_id' => $user->id,
        'is_complete' => 1,
    ]);
});

test('nik must be unique', function () {
    $admin = makeUserWithRole('super-admin');
    $farmerRole = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $u1 = User::factory()->create(['role_id' => $farmerRole->id]);
    $u2 = User::factory()->create(['role_id' => $farmerRole->id]);

    $this->actingAs($admin)
        ->post('/farmers', ['user_id' => $u1->id, 'nik' => '3273010101900003'])
        ->assertRedirect(route('farmers.index'));

    $this->actingAs($admin)
        ->post('/farmers', ['user_id' => $u2->id, 'nik' => '3273010101900003'])
        ->assertSessionHasErrors('nik');
});

// ---------------------------------------------------------------------------
// Organisasi
// ---------------------------------------------------------------------------

test('organization requires user with matching role', function () {
    $admin = makeUserWithRole('super-admin');
    $farmerRole = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $pengepulRole = Role::firstOrCreate(['slug' => 'pengepul'], ['name' => 'Pengepul']);
    $farmerUser = User::factory()->create(['role_id' => $farmerRole->id]);
    $pengepulUser = User::factory()->create(['role_id' => $pengepulRole->id]);

    // Role user tidak cocok dengan jenis organisasi → ditolak
    $this->actingAs($admin)
        ->post('/organizations', [
            'user_id' => $pengepulUser->id,
            'type' => 'cooperative',
            'name' => 'Koperasi Uji',
            'status' => 'active',
        ])
        ->assertSessionHasErrors('user_id');

    // Role farmer tidak boleh jadi penghubung organisasi sama sekali
    $this->actingAs($admin)
        ->post('/organizations', [
            'user_id' => $farmerUser->id,
            'type' => 'pengepul',
            'name' => 'Pengepul Uji',
            'status' => 'active',
        ])
        ->assertSessionHasErrors('user_id');

    // Cocok → dibuat
    $this->actingAs($admin)
        ->post('/organizations', [
            'user_id' => $pengepulUser->id,
            'type' => 'pengepul',
            'name' => 'Pengepul Uji',
            'status' => 'active',
        ])
        ->assertRedirect(route('organizations.index'));

    $this->assertDatabaseHas('organizations', [
        'user_id' => $pengepulUser->id,
        'type' => 'pengepul',
        'name' => 'Pengepul Uji',
    ]);
});

test('a user can only be linked to one organization', function () {
    $admin = makeUserWithRole('super-admin');
    $pengepulRole = Role::firstOrCreate(['slug' => 'pengepul'], ['name' => 'Pengepul']);
    $user = User::factory()->create(['role_id' => $pengepulRole->id]);

    $this->actingAs($admin)
        ->post('/organizations', [
            'user_id' => $user->id,
            'type' => 'pengepul',
            'name' => 'Pertama',
            'status' => 'active',
        ])
        ->assertRedirect(route('organizations.index'));

    $this->actingAs($admin)
        ->post('/organizations', [
            'user_id' => $user->id,
            'type' => 'pengepul',
            'name' => 'Kedua',
            'status' => 'active',
        ])
        ->assertSessionHasErrors('user_id');
});

// ---------------------------------------------------------------------------
// Dashboard
// ---------------------------------------------------------------------------

test('each role sees its own dashboard', function () {
    $admin = makeUserWithRole('super-admin');
    $farmerRole = Role::firstOrCreate(['slug' => 'farmer'], ['name' => 'Farmer']);
    $pengepulRole = Role::firstOrCreate(['slug' => 'pengepul'], ['name' => 'Pengepul']);
    $collectorRole = Role::firstOrCreate(['slug' => 'collector'], ['name' => 'Collector']);
    $cooperativeRole = Role::firstOrCreate(['slug' => 'cooperative'], ['name' => 'Cooperative']);
    $exporterRole = Role::firstOrCreate(['slug' => 'exporter'], ['name' => 'Exporter']);

    $this->actingAs($admin)->get(route('dashboard'))->assertOk()->assertSee('Pengguna per Role');

    $farmer = User::factory()->create(['role_id' => $farmerRole->id]);
    \App\Models\FarmerProfile::create(['user_id' => $farmer->id, 'nik' => '3273010101900009']);
    $this->actingAs($farmer)->get(route('dashboard'))->assertOk()->assertSee('Profil Saya');

    $pengepul = User::factory()->create(['role_id' => $pengepulRole->id]);
    $this->actingAs($pengepul)->get(route('dashboard'))->assertOk()->assertSee('Profil Organisasi');

    $collector = User::factory()->create(['role_id' => $collectorRole->id]);
    $this->actingAs($collector)->get(route('dashboard'))->assertOk()->assertSee('Informasi Tugas');

    $cooperative = User::factory()->create(['role_id' => $cooperativeRole->id]);
    $this->actingAs($cooperative)->get(route('dashboard'))->assertOk()->assertSee('Profil Koperasi');

    $exporter = User::factory()->create(['role_id' => $exporterRole->id]);
    $this->actingAs($exporter)->get(route('dashboard'))->assertOk()->assertSee('Profil Eksportir');
});

test('legacy user role falls back to default dashboard', function () {
    $user = makeUserWithRole('user');

    $this->actingAs($user)->get(route('dashboard'))->assertOk();
});

// ---------------------------------------------------------------------------
// Seeder idempoten
// ---------------------------------------------------------------------------

test('coffee seeders are idempotent', function () {
    $this->seed(\Database\Seeders\CoffeeRolesSeeder::class);
    $this->seed(\Database\Seeders\CoffeeRolesSeeder::class);

    $this->seed(\Database\Seeders\CoffeeMenuSeeder::class);
    $this->seed(\Database\Seeders\CoffeeMenuSeeder::class);

    $this->seed(\Database\Seeders\CoffeeMasterSeeder::class);
    $this->seed(\Database\Seeders\CoffeeMasterSeeder::class);

    $this->assertSame(5, Role::whereIn('slug', ['farmer', 'pengepul', 'collector', 'cooperative', 'exporter'])->count());
    $this->assertSame(2, \App\Models\CoffeeCommodity::count());
    $this->assertSame(6, \App\Models\CoffeeVariety::count());
    $this->assertSame(5, \App\Models\CoffeeGrade::count());

    // Menu master-data + anaknya ada
    $this->assertDatabaseHas('menus', ['slug' => 'master-data']);
    $this->assertDatabaseHas('menus', ['slug' => 'organizations.index']);
    $this->assertDatabaseHas('menus', ['slug' => 'farmers.index']);
    $this->assertDatabaseHas('menus', ['slug' => 'commodities.index']);
});
