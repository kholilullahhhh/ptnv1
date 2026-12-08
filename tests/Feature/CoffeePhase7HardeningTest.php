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
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeePhase6MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeePhase5MenuSeeder::class);
    $this->seed(CoffeePhase6MenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

function p7User(string $slug, array $attrs = []): User
{
    $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug)]);
    return User::factory()->create(array_merge(['role_id' => $role->id, 'password' => Hash::make('password')], $attrs));
}

function grantP7(string $role, string $menu, array $p): void
{
    $r = Role::where('slug', $role)->firstOrFail();
    $m = Menu::where('slug', $menu)->firstOrFail();
    $r->menus()->syncWithoutDetaching([$m->id => ['can_create' => $p[0], 'can_read' => $p[1], 'can_update' => $p[2], 'can_delete' => $p[3]]]);
}

function p7Lot(User $owner, float $qty = 100): CoffeeLot
{
    $v = CoffeeVariety::with('commodity')->first();
    $land = FarmerLand::create(['farmer_id' => $owner->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'verified']);
    return CoffeeLot::create([
        'code' => 'LOT-P7-' . uniqid(),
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

test('user without menu grant gets 403 on protected module', function () {
    $role = Role::firstOrCreate(['slug' => 'no-grant'], ['name' => 'No Grant']);
    $user = User::factory()->create(['role_id' => $role->id]);
    $this->actingAs($user)->get(route('offers.index'))->assertForbidden();
    $this->actingAs($user)->get(route('contracts.index'))->assertForbidden();
    $this->actingAs($user)->get(route('payments.index'))->assertForbidden();
});

test('farmer cannot see other farmers offer detail', function () {
    $farmerA = p7User('farmer');
    $farmerB = p7User('farmer');
    $buyer = p7User('kelompok');
    grantP7('farmer', 'offers.index', [false, true, true, false]);
    $lot = p7Lot($farmerA, 20);
    $offer = Offer::create([
        'code' => 'OFR-P7-1', 'direction' => 'purchase', 'offerer_id' => $buyer->id, 'receiver_id' => $farmerA->id,
        'lot_id' => $lot->id, 'commodity_id' => $lot->commodity_id, 'variety_id' => $lot->variety_id,
        'quantity_kg' => 20, 'unit_price' => 1000, 'currency' => 'IDR', 'total_amount' => 20000, 'status' => 'pending',
    ]);

    $this->actingAs($farmerB)->get(route('offers.show', $offer->id))->assertForbidden();
});

test('non party cannot confirm payment', function () {
    $payer = p7User('exporter');
    $payee = p7User('cooperative');
    $intruder = p7User('farmer');
    grantP7('farmer', 'payments.index', [true, true, true, false]);
    $payment = Payment::create([
        'code' => 'PAY-P7-1', 'payer_id' => $payer->id, 'payee_id' => $payee->id,
        'amount' => 1000, 'currency' => 'IDR', 'method' => 'transfer', 'status' => 'pending',
    ]);

    $this->actingAs($intruder)->post(route('payments.confirm', $payment->id))->assertForbidden();
});

test('report export routes respect permission mapping', function () {
    $role = Role::firstOrCreate(['slug' => 'no-report2'], ['name' => 'No Report2']);
    $user = User::factory()->create(['role_id' => $role->id]);
    $this->actingAs($user)->get(route('reports.export.excel'))->assertForbidden();
    $this->actingAs($user)->get(route('reports.export.pdf'))->assertForbidden();
});

test('notification read is scoped to owner', function () {
    $a = p7User('farmer');
    $b = p7User('farmer');
    $a->notify(new \App\Notifications\SimpleDbNotification('T', 'M'));
    $nid = $a->notifications()->first()->id;

    $this->actingAs($b)->post(route('notifications.read', $nid))->assertNotFound();
});
