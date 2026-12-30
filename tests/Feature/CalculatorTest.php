<?php

use App\Models\CalculatorComparison;
use App\Models\CalculatorCostItem;
use App\Models\CalculatorParameter;
use App\Models\CalculatorParameterVersion;
use App\Models\CalculatorResult;
use App\Models\CalculatorResultSnapshot;
use App\Models\CalculatorScenario;
use App\Models\CoffeeCommodity;
use App\Models\Menu;
use App\Models\Offer;
use App\Models\Role;
use App\Models\User;
use App\Services\Calculator\CalculatorService;
use Database\Seeders\CalculatorMenuSeeder;
use Database\Seeders\CalculatorParameterSeeder;
use Database\Seeders\CoffeeRolesSeeder;
use Database\Seeders\RoleAndMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleAndMenuSeeder::class);
    $this->seed(CoffeeRolesSeeder::class);
    $this->seed(CalculatorMenuSeeder::class);
    $this->seed(CalculatorParameterSeeder::class);
});

function calcUser(string $roleSlug): User
{
    $role = Role::firstOrCreate(
        ['slug' => $roleSlug],
        ['name' => ucfirst(str_replace('-', ' ', $roleSlug))]
    );

    return User::factory()->create(['role_id' => $role->id]);
}

function calcAssertClose(float $expected, float $actual, float $delta = 0.01): void
{
    expect(abs($expected - $actual))->toBeLessThanOrEqual($delta);
}

test('engine menghitung biaya budidaya, rendemen 5:1 vs 5,5:1, HPP, margin, profit dan BEP dari parameter master', function () {
    $service = app(CalculatorService::class);
    $result = $service->preview([]);

    $c = $result['sections']['cultivation'];
    calcAssertClose(6000, $c['production_ceri_kg'], 0.001);
    calcAssertClose(3500, $c['pre_harvest_per_kg_ceri'], 0.01);
    calcAssertClose(5500, $c['harvest_per_kg_ceri'], 0.01);
    calcAssertClose(9000, $c['total_cost_per_kg_ceri'], 0.01);

    $cp = $result['sections']['ceri_price'];
    calcAssertClose(9000, $cp['asalan_price'], 0.01);
    calcAssertClose(18000, $cp['ceri_merah_price'], 0.01);
    calcAssertClose(4500, $cp['ceri_reject_price'], 0.01);

    $p = $result['sections']['production'];
    calcAssertClose(5, $p['rendemen_ratio'], 0.0001);
    calcAssertClose(90000, $p['raw_material_per_kg_gb'], 0.01);
    calcAssertClose(13000, $p['processing_total_per_kg_gb'], 0.01);
    calcAssertClose(103000, $p['hpp_per_kg_gb'], 0.01);

    $comp = $result['sections']['rendemen_comparison'];
    calcAssertClose(5.5, $comp['conservative']['rendemen_ratio'], 0.01);

    $h = $result['sections']['hpp'];
    calcAssertClose(10, $h['target_margin_percent'], 0.001);
    calcAssertClose(113300, $h['selling_price_per_kg_gb'], 0.01);

    $pb = $result['sections']['profit_bep'];
    calcAssertClose(100000, $pb['variable_cost_per_kg_gb'], 0.01);
    calcAssertClose(13300, $pb['contribution_margin_per_kg_gb'], 0.01);
    calcAssertClose(6000000, $pb['fixed_cost_per_month'], 0.01);
    calcAssertClose(6000000 / 13300, $pb['bep_units_kg'], 0.01);
    calcAssertClose(206000000, $pb['total_cost'], 0.01);
    calcAssertClose(20600000, $pb['profit_monthly'], 0.01);
    expect($pb['status'])->toBe('profit');

    expect($result['warnings'])->toBeEmpty();
});

test('perbandingan rendemen konservatif dihitung dari rasio 5,5:1 yang sama', function () {
    $result = app(CalculatorService::class)->preview([]);
    $comp = $result['sections']['rendemen_comparison'];

    $ratio = 100 / 18.18;
    // Bahan baku 18.000/kg ceri x rasio + biaya pascapanen (300+600+500)/kg ceri x rasio + hulling 1.500 + kemasan 1.500 + overhead 3.000.
    $expectedConservative = 18000 * $ratio + 1400 * $ratio + 1500 + 1500 + 3000;
    calcAssertClose($expectedConservative, $comp['conservative']['hpp_per_kg_gb'], 0.05);
    calcAssertClose($expectedConservative - 103000, $comp['difference']['hpp_per_kg_gb'], 0.05);
    // Rujukan audit: pembulatan manual workbook 13.500 vs hasil rumus 13.700 (selisih Rp200).
    calcAssertClose(13700, $comp['conservative']['processing_total_per_kg_gb'], 1.0);
});

test('BEP tidak dihitung bila contribution margin negatif dan validasi memberi peringatan', function () {
    $result = app(CalculatorService::class)->preview([
        'selling_price_per_kg_gb' => 90000,
    ]);

    $pb = $result['sections']['profit_bep'];
    expect($pb['bep_units_kg'])->toBeNull();
    expect($pb['bep_revenue'])->toBeNull();
    expect($pb['status'])->toBe('unavailable');
    expect($pb['profit_monthly'])->toBeLessThan(0);
    expect($result['warnings'])->not->toBeEmpty();
});

test('distribusi nilai dihitung dari komponen rumus dan totalnya sama dengan harga jual', function () {
    $result = app(CalculatorService::class)->preview([]);
    $d = $result['sections']['distribution'];

    expect(array_keys($d['components']))->toBe(['petani', 'kolektor', 'prosesor', 'koperasi']);
    calcAssertClose($d['total_value_per_kg_gb'], $d['sum_amount'], 0.01);
    calcAssertClose(100, $d['sum_percent'], 0.01);
    calcAssertClose(113300, $d['sum_amount'], 0.01);

    // Bukan angka statis 60/5/25/10: persentase mengikuti komponen aktual.
    $tani = $d['components']['petani'];
    $kolektor = $d['components']['kolektor'];
    $koperasi = $d['components']['koperasi'];
    calcAssertClose(5 * 18000 - 5 * 500, $tani['amount'], 0.01);
    calcAssertClose(5 * 500, $kolektor['amount'], 0.01);
    calcAssertClose(10300 * 0.2, $koperasi['amount'], 0.01);
    calcAssertClose(77.23, $tani['percent'], 0.1);
    calcAssertClose(1.82, $koperasi['percent'], 0.1);
});

test('parameter master memiliki riwayat versi saat nilainya diubah', function () {
    $param = CalculatorParameter::where('code', 'default_target_margin_percent')->firstOrFail();
    expect($param->versions()->count())->toBe(1);

    $param->update(['current_value' => 15, 'notes' => 'uji']);

    $param->refresh();
    expect($param->versions()->count())->toBe(2);
    expect((float) $param->versions()->orderByDesc('version')->first()->value)->toBe(15.0);
    expect(CalculatorParameterVersion::where('parameter_id', $param->id)->count())->toBe(2);

    $result = app(CalculatorService::class)->preview([]);
    calcAssertClose(103000 * 1.15, $result['summary']['selling_price_per_kg_gb'], 0.01);
});

test('admin dapat menyimpan skenario, hasil dan snapshot tersimpan; riwayat snapshot tidak berubah setelah parameter berubah', function () {
    $admin = calcUser('admin');

    $response = $this->actingAs($admin)->post(route('calculator.scenarios.store'), [
        'name' => 'Robusta Lampung Uji',
        'description' => 'Skenario pengujian',
        'module' => 'full',
        'inputs' => [
            'area_ha' => 1,
            'trees_per_ha' => 1600,
            'ceri_per_tree_kg' => 3.75,
            'rendemen_percent' => 20,
            'conservative_rendemen_percent' => 18.18,
        ],
    ]);

    $scenario = CalculatorScenario::firstOrFail();
    $response->assertRedirect(route('calculator.scenarios.show', $scenario->id));

    expect($scenario->code)->toStartWith('KALK-');
    expect(CalculatorResult::where('scenario_id', $scenario->id)->exists())->toBeTrue();
    expect(CalculatorResultSnapshot::where('scenario_id', $scenario->id)->count())->toBe(1);
    expect(CalculatorCostItem::where('scenario_id', $scenario->id)->count())->toBeGreaterThan(5);

    $v1 = $scenario->snapshots()->firstOrFail();
    $v1Selling = $v1->result['summary']['selling_price_per_kg_gb'];
    calcAssertClose(113300, $v1Selling, 0.01);

    // Ubah parameter master margin default
    $param = CalculatorParameter::where('code', 'default_target_margin_percent')->firstOrFail();
    $this->actingAs($admin)->put(route('calculator.parameters.update', $param->id), [
        'name' => $param->name,
        'category' => $param->category,
        'basis' => $param->basis,
        'unit' => $param->unit,
        'value_type' => $param->value_type,
        'current_value' => 15,
        'source' => $param->source,
        'effective_date' => now()->toDateString(),
        'is_active' => 1,
        'sort_order' => $param->sort_order,
        'change_notes' => 'Uji perubahan margin',
    ])->assertRedirect();

    $this->actingAs($admin)->post(route('calculator.scenarios.recalculate', $scenario->id))->assertRedirect();

    $scenario->refresh();
    expect($scenario->snapshots()->count())->toBe(2);
    $latest = $scenario->snapshots()->orderByDesc('version')->firstOrFail();
    calcAssertClose(103000 * 1.15, $latest->result['summary']['selling_price_per_kg_gb'], 0.01);

    // Snapshot lama tetap immutable
    $v1->refresh();
    calcAssertClose(113300, $v1->result['summary']['selling_price_per_kg_gb'], 0.01);
    calcAssertClose(10, $v1->parameters['default_target_margin_percent']['value'], 0.001);
    calcAssertClose(15, $latest->parameters['default_target_margin_percent']['value'], 0.001);

    // Halaman detail dapat dirender
    $this->actingAs($admin)->get(route('calculator.scenarios.show', $scenario->id))->assertOk()->assertSee('Robusta Lampung Uji');
});

test('dashboard dan modul kalkulator dapat dirender untuk admin dengan data nyata', function () {
    $admin = calcUser('admin');

    $this->actingAs($admin)->get(route('calculator.dashboard.index'))->assertOk()->assertSee('Dashboard Kalkulator');
    $this->actingAs($admin)->get(route('calculator.cultivation.index'))->assertOk()->assertSee('Kalkulator Biaya Budidaya');
    $this->actingAs($admin)->get(route('calculator.ceri-price.index'))->assertOk();
    $this->actingAs($admin)->get(route('calculator.production.index'))->assertOk();
    $this->actingAs($admin)->get(route('calculator.hpp.index'))->assertOk();
    $this->actingAs($admin)->get(route('calculator.profit-bep.index'))->assertOk();
    $this->actingAs($admin)->get(route('calculator.distribution.index'))->assertOk();

    $this->actingAs($admin)->post(route('calculator.cultivation.calculate'), [
        'save_scenario' => 1,
        'name' => 'Simpan via Modul',
        'inputs' => [
            'area_ha' => 2,
            'trees_per_ha' => 1600,
            'ceri_per_tree_kg' => 3.75,
        ],
    ])->assertRedirect();

    expect(CalculatorScenario::where('name', 'Simpan via Modul')->exists())->toBeTrue();

    $scenario = CalculatorScenario::firstOrFail();
    $this->actingAs($admin)->get(route('calculator.scenarios.index'))->assertOk()->assertSee('Simpan via Modul');
    $this->actingAs($admin)->get(route('calculator.scenarios.print', $scenario->id))->assertOk();
    $this->actingAs($admin)->get(route('calculator.scenarios.export.pdf', $scenario->id))->assertOk();
    $this->actingAs($admin)->get(route('calculator.scenarios.export.excel', $scenario->id))->assertOk();
});

test('perbandingan skenario menyimpan dan menampilkan metrik antar skenario', function () {
    $admin = calcUser('admin');
    $a = app(CalculatorService::class)->saveScenario([
        'name' => 'Skenario A',
        'inputs' => ['target_margin_percent' => 10],
    ]);
    $b = app(CalculatorService::class)->saveScenario([
        'name' => 'Skenario B',
        'inputs' => ['target_margin_percent' => 15],
    ]);

    $this->actingAs($admin)->post(route('calculator.scenarios.compare'), [
        'scenario_ids' => [$a->id, $b->id],
        'name' => 'Banding A vs B',
    ])->assertOk()->assertSee('Skenario A')->assertSee('Skenario B')->assertSee('Matriks Perbandingan Metrik');

    $comparison = CalculatorComparison::firstOrFail();
    expect($comparison->scenario_ids)->toBe([$a->id, $b->id]);
    expect($comparison->comparison['columns'])->toHaveCount(2);

    $this->actingAs($admin)->get(route('calculator.comparisons.show', $comparison->id))->assertOk();
});

test('RBAC: visitor ditolak, petani tidak dapat mengelola parameter dan tidak melihat riwayat pengguna lain', function () {
    $visitor = calcUser('visitor');
    $farmer = calcUser('farmer');
    $admin = calcUser('admin');

    $this->actingAs($visitor)->get(route('calculator.dashboard.index'))->assertForbidden();

    $param = CalculatorParameter::where('code', 'upah_petik_merah')->firstOrFail();
    $this->actingAs($farmer)->get(route('calculator.parameters.index'))->assertOk();
    $this->actingAs($farmer)->put(route('calculator.parameters.update', $param->id), [
        'name' => $param->name,
        'category' => $param->category,
        'basis' => $param->basis,
        'current_value' => 9999,
    ])->assertForbidden();

    $this->actingAs($admin);
    $scenario = app(CalculatorService::class)->saveScenario([
        'name' => 'Milik Admin',
        'inputs' => [],
    ]);

    $this->actingAs($farmer)->get(route('calculator.scenarios.show', $scenario->id))->assertForbidden();
    $this->actingAs($farmer)->get(route('calculator.scenarios.index'))->assertOk()->assertDontSee('Milik Admin');
    $this->actingAs($admin)->get(route('calculator.scenarios.show', $scenario->id))->assertOk();
});

test('menu kapabilitas kalkulator tersembunyi dari sidebar namun tetap dipakai untuk izin', function () {
    $caps = [
        'calculator.cap.simulate',
        'calculator.cap.edit-parameter',
        'calculator.cap.delete-simulation',
        'calculator.cap.manage-parameters',
        'calculator.cap.view-all-history',
        'calculator.cap.export',
        'calculator.cap.use-in-offer',
    ];

    foreach ($caps as $slug) {
        $menu = Menu::where('slug', $slug)->firstOrFail();
        expect((bool) $menu->is_active)->toBeFalse();
        expect($menu->parent_id)->toBeNull();
    }

    $parent = Menu::where('slug', 'calculator')->firstOrFail();
    expect((bool) $parent->is_active)->toBeTrue();
    $children = Menu::where('parent_id', $parent->id)->get();
    expect($children)->toHaveCount(9);
    expect($children->every(fn ($menu) => (bool) $menu->is_active))->toBeTrue();
});

test('admin dapat mengelola parameter master dan halaman pengaturan dirender', function () {
    $admin = calcUser('admin');

    $this->actingAs($admin)->get(route('calculator.parameters.index'))->assertOk()->assertSee('Pengaturan Parameter');
    $this->actingAs($admin)->get(route('calculator.parameters.create'))->assertOk()->assertSee('Tambah Parameter');

    $this->actingAs($admin)->post(route('calculator.parameters.store'), [
        'code' => 'biaya_uji_baru',
        'name' => 'Biaya Uji Baru',
        'category' => 'pascapanen',
        'basis' => 'per_kg_gb',
        'unit' => 'Rp/kg GB',
        'value_type' => 'decimal',
        'current_value' => 250,
        'source' => 'Pengujian',
        'effective_date' => now()->toDateString(),
        'is_active' => 1,
        'sort_order' => 99,
    ])->assertRedirect(route('calculator.parameters.index'));

    $created = CalculatorParameter::where('code', 'biaya_uji_baru')->firstOrFail();
    expect($created->versions()->count())->toBe(1);

    $this->actingAs($admin)->get(route('calculator.parameters.edit', $created->id))->assertOk()->assertSee('Riwayat Versi');

    $this->actingAs($admin)->put(route('calculator.parameters.update', $created->id), [
        'name' => 'Biaya Uji Baru',
        'category' => 'pascapanen',
        'basis' => 'per_kg_gb',
        'unit' => 'Rp/kg GB',
        'current_value' => 300,
        'source' => 'Pengujian',
        'effective_date' => now()->toDateString(),
        'is_active' => 1,
        'change_notes' => 'Naik menjadi 300',
    ])->assertRedirect(route('calculator.parameters.edit', $created->id));

    $created->refresh();
    expect((float) $created->current_value)->toBe(300.0);
    expect($created->versions()->count())->toBe(2);
    expect($created->versions()->orderByDesc('version')->first()->notes)->toBe('Naik menjadi 300');

    // Parameter yang sudah berversi dinonaktifkan, bukan dihapus permanen.
    $this->actingAs($admin)->delete(route('calculator.parameters.destroy', $created->id))
        ->assertRedirect(route('calculator.parameters.index'));
    expect(CalculatorParameter::where('code', 'biaya_uji_baru')->first()->is_active)->toBeFalse();
});

test('integrasi penawaran memerlukan konfirmasi eksplisit dan menyimpan tautan skenario serta snapshot', function () {
    $admin = calcUser('admin');
    $receiver = calcUser('buyer');

    $commodity = CoffeeCommodity::create(['name' => 'Robusta', 'is_active' => true]);
    $scenario = app(CalculatorService::class)->saveScenario([
        'name' => 'Skenario Penawaran',
        'inputs' => ['target_margin_percent' => 10],
        'links' => ['commodity_id' => $commodity->id],
    ]);
    $snapshot = $scenario->snapshots()->firstOrFail();

    $payload = [
        'direction' => 'sale',
        'receiver_id' => $receiver->id,
        'quantity_kg' => 1000,
        'unit_price' => 113300,
        'valid_until' => now()->addDays(7)->toDateString(),
    ];

    $this->actingAs($admin)
        ->postJson(route('calculator.scenarios.use-in-offer', $scenario->id), $payload)
        ->assertUnprocessable();

    expect(Offer::count())->toBe(0);

    $this->actingAs($admin)
        ->post(route('calculator.scenarios.use-in-offer', $scenario->id), array_merge($payload, ['confirmed' => '1']))
        ->assertRedirect();

    $offer = Offer::firstOrFail();
    expect($offer->calculator_scenario_id)->toBe($scenario->id);
    expect($offer->calculator_snapshot_id)->toBe($snapshot->id);
    expect((float) $offer->unit_price)->toBe(113300.0);
    expect($offer->commodity_id)->toBe($commodity->id);
});
