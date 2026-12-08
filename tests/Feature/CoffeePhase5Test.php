<?php

use App\Models\CoffeeCommodity;
use App\Models\CoffeeLot;
use App\Models\CoffeeVariety;
use App\Models\Contract;
use App\Models\FarmerLand;
use App\Models\Menu;
use App\Models\Offer;
use App\Models\Payment;
use App\Models\Role;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\CoffeeMasterSeeder;
use Database\Seeders\CoffeeMenuSeeder;
use Database\Seeders\CoffeePhase4MenuSeeder;
use Database\Seeders\CoffeePhase5MenuSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CoffeeMenuSeeder::class);
    $this->seed(CoffeePhase4MenuSeeder::class);
    $this->seed(CoffeePhase5MenuSeeder::class);
    $this->seed(CoffeeMasterSeeder::class);
});

function p5User(string $slug, array $attrs = []): User
{
    $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug)]);
    return User::factory()->create(array_merge(['role_id' => $role->id, 'password' => Hash::make('password')], $attrs));
}

function grantP5(string $role, string $menu, array $p): void
{
    $r = Role::where('slug', $role)->firstOrFail();
    $m = Menu::where('slug', $menu)->firstOrFail();
    $r->menus()->syncWithoutDetaching([$m->id => ['can_create' => $p[0], 'can_read' => $p[1], 'can_update' => $p[2], 'can_delete' => $p[3]]]);
}

function makeLot(User $owner, float $qty = 100): CoffeeLot
{
    $v = CoffeeVariety::with('commodity')->first();
    $land = FarmerLand::create(['farmer_id' => $owner->id, 'name' => 'L', 'area_hectares' => 1, 'variety_id' => $v->id, 'status' => 'verified']);
    return CoffeeLot::create([
        'code' => 'LOT-T-' . uniqid(),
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

test('offer create does not change stock', function () {
    $farmer = p5User('farmer');
    $kelompok = p5User('kelompok');
    grantP5('kelompok', 'offers.index', [true, true, true, true]);
    $lot = makeLot($farmer, 50);

    $this->actingAs($kelompok)->post(route('offers.store'), [
        'direction' => 'purchase',
        'receiver_id' => $farmer->id,
        'lot_id' => $lot->id,
        'quantity_kg' => 10,
        'unit_price' => 50000,
        'currency' => 'IDR',
    ])->assertRedirect(route('offers.index'));

    $lot->refresh();
    expect((float) $lot->remaining_kg)->toBe(50.0)
        ->and($lot->owner_id)->toBe($farmer->id)
        ->and(StockMovement::count())->toBe(0)
        ->and(Offer::count())->toBe(1);
});

test('accepting offer transfers lot ownership and records stock movements', function () {
    $farmer = p5User('farmer');
    $kelompok = p5User('kelompok');
    grantP5('farmer', 'offers.index', [false, true, true, false]);
    grantP5('kelompok', 'offers.index', [true, true, true, true]);
    $lot = makeLot($farmer, 40);

    $offer = Offer::create([
        'code' => 'OFR-T-1', 'direction' => 'purchase', 'offerer_id' => $kelompok->id, 'receiver_id' => $farmer->id,
        'lot_id' => $lot->id, 'commodity_id' => $lot->commodity_id, 'variety_id' => $lot->variety_id,
        'quantity_kg' => 40, 'unit_price' => 1000, 'currency' => 'IDR', 'total_amount' => 40000, 'status' => 'pending',
    ]);

    $this->actingAs($farmer)->post(route('offers.accept', $offer->id))->assertRedirect(route('offers.index'));

    $offer->refresh(); $lot->refresh();
    expect($offer->status)->toBe('accepted')
        ->and($offer->transaction_id)->not->toBeNull()
        ->and($lot->owner_id)->toBe($kelompok->id)
        ->and((float) $lot->remaining_kg)->toBe(0.0)
        ->and($lot->status)->toBe('sold');

    $tx = Transaction::find($offer->transaction_id);
    expect($tx)->not->toBeNull()->and($tx->seller_id)->toBe($farmer->id)->and($tx->buyer_id)->toBe($kelompok->id);
    expect(StockMovement::where('lot_id', $lot->id)->count())->toBeGreaterThanOrEqual(2);
});

test('farmer cannot view other party transaction', function () {
    $farmerA = p5User('farmer');
    $farmerB = p5User('farmer');
    $buyer = p5User('kelompok');
    $tx = Transaction::create([
        'code' => 'TRX-T-1', 'type' => 'sale', 'seller_id' => $farmerA->id, 'buyer_id' => $buyer->id,
        'transacted_at' => now(), 'currency' => 'IDR', 'total_amount' => 1000, 'status' => 'confirmed',
    ]);

    grantP5('farmer', 'transactions.index', [false, true, false, false]);
    $this->actingAs($farmerB)->get(route('transactions.show', $tx->id))->assertForbidden();
});

test('payment can be confirmed by payee', function () {
    $payer = p5User('exporter');
    $payee = p5User('cooperative');
    grantP5('cooperative', 'payments.index', [false, true, true, false]);
    $payment = Payment::create([
        'code' => 'PAY-T-1', 'payer_id' => $payer->id, 'payee_id' => $payee->id,
        'amount' => 500000, 'currency' => 'IDR', 'method' => 'transfer', 'status' => 'pending',
    ]);

    $this->actingAs($payee)->post(route('payments.confirm', $payment->id))->assertRedirect(route('payments.index'));
    $payment->refresh();
    expect($payment->status)->toBe('confirmed')->and($payment->confirmed_at)->not->toBeNull();
});
