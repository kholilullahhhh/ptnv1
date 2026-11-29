<?php

use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\Contract;
use App\Models\FarmerLand;
use App\Models\Menu;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\SimpleDbNotification;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeePhase6MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeePhase5MenuSeeder::class);
    $this->seed(CoffeePhase6MenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

function p6User(string $slug, array $attrs = []): User
{
    $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug)]);
    return User::factory()->create(array_merge(['role_id' => $role->id, 'password' => Hash::make('password')], $attrs));
}

function grantP6(string $role, string $menu, array $p): void
{
    $r = Role::where('slug', $role)->firstOrFail();
    $m = Menu::where('slug', $menu)->firstOrFail();
    $r->menus()->syncWithoutDetaching([$m->id => ['can_create' => $p[0], 'can_read' => $p[1], 'can_update' => $p[2], 'can_delete' => $p[3]]]);
}

function p6Lot(User $owner, float $qty = 100): CoffeeLot
{
    $v = CoffeeVariety::with('commodity')->first();
    $land = FarmerLand::create(['farmer_id' => $owner->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'verified']);
    return CoffeeLot::create([
        'code' => 'LOT-P6-' . uniqid(),
        'owner_id' => $owner->id,
        'variety_id' => $v->id,
        'commodity_id' => $v->commodity_id,
        'quantity_kg' => $qty,
        'remaining_kg' => $qty,
        'processing_method' => 'washed',
        'status' => 'available',
        'origin_land_id' => $land->id,
    ]);
}

test('reports index is forbidden without grant', function () {
    $role = Role::firstOrCreate(['slug' => 'no-report'], ['name' => 'No Report']);
    $user = User::factory()->create(['role_id' => $role->id, 'password' => Hash::make('password')]);
    $this->actingAs($user)->get(route('reports.index'))->assertForbidden();
});

test('admin can view reports summary', function () {
    $admin = p6User('admin');
    grantP6('admin', 'reports.index', [false, true, false, false]);
    $this->actingAs($admin)->get(route('reports.index'))->assertOk()->assertSee('Laporan Ringkasan');
});

test('report summary is scoped for non-admin user', function () {
    $farmerA = p6User('farmer');
    $farmerB = p6User('farmer');
    $buyer = p6User('pengepul');
    grantP6('farmer', 'reports.index', [false, true, false, false]);

    p6Lot($farmerA, 50);
    p6Lot($farmerB, 70);

    Transaction::create(['code' => 'TRX-A', 'type' => 'sale', 'seller_id' => $farmerA->id, 'buyer_id' => $buyer->id, 'transacted_at' => now(), 'currency' => 'IDR', 'total_amount' => 1000, 'status' => 'confirmed']);
    Transaction::create(['code' => 'TRX-B', 'type' => 'sale', 'seller_id' => $farmerB->id, 'buyer_id' => $buyer->id, 'transacted_at' => now(), 'currency' => 'IDR', 'total_amount' => 2000, 'status' => 'confirmed']);

    $resp = $this->actingAs($farmerA)->get(route('reports.index'));
    $resp->assertOk();
    $resp->assertViewHas('summary', function ($summary) {
        return $summary['lots'] === 1 && $summary['transactions'] === 1 && (float) $summary['transaction_value'] === 1000.0;
    });
});

test('notifications page and mark read work', function () {
    $user = p6User('farmer');
    $user->notify(new SimpleDbNotification('Test', 'Pesan uji', ['x' => 1]));
    $notification = $user->notifications()->first();

    $this->actingAs($user)->get(route('notifications.index'))->assertOk()->assertSee('Test');
    $this->actingAs($user)->post(route('notifications.read', $notification->id))->assertRedirect();
    expect($notification->fresh()->read_at)->not->toBeNull();
});

test('mark all notifications as read works', function () {
    $user = p6User('farmer');
    $user->notify(new SimpleDbNotification('A', 'A'));
    $user->notify(new SimpleDbNotification('B', 'B'));

    $this->actingAs($user)->post(route('notifications.readAll'))->assertRedirect();
    expect($user->fresh()->unreadNotifications()->count())->toBe(0);
});

test('accept offer sends db notification to offerer', function () {
    $farmer = p6User('farmer');
    $pengepul = p6User('pengepul');
    grantP6('farmer', 'offers.index', [false, true, true, false]);
    $lot = p6Lot($farmer, 30);

    $offer = Offer::create([
        'code' => 'OFR-P6-1', 'direction' => 'purchase', 'offerer_id' => $pengepul->id, 'receiver_id' => $farmer->id,
        'lot_id' => $lot->id, 'commodity_id' => $lot->commodity_id, 'variety_id' => $lot->variety_id,
        'quantity_kg' => 30, 'unit_price' => 1000, 'currency' => 'IDR', 'total_amount' => 30000, 'status' => 'pending',
    ]);

    $this->actingAs($farmer)->post(route('offers.accept', $offer->id))->assertRedirect();
    expect($pengepul->fresh()->notifications()->count())->toBeGreaterThan(0);
    expect($pengepul->fresh()->notifications()->first()->data['title'] ?? '')->toBe('Penawaran diterima');
});
