<?php

use App\Models\CatalogOrder;
use App\Models\Menu;
use App\Models\Products;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\Catalog\CartService;
use App\Services\SettingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

function makeCatalogTestProduct(array $overrides = []): Products
{
    return Products::create(array_merge([
        'cover' => 'images/landing/quality-green-beans.jpg',
        'name' => 'Robusta Uji ' . uniqid(),
        'sku' => 'RB-TEST-' . strtoupper(bin2hex(random_bytes(3))),
        'category' => 'Green Bean',
        'origin' => 'Lampung Barat',
        'price' => 90000,
        'quantity' => 10,
        'unit' => 'kg',
        'description' => 'Produk uji katalog kopi Robusta.',
        'is_active' => true,
    ], $overrides));
}

function checkoutCustomerPayload(array $overrides = []): array
{
    return array_merge([
        'customer_name' => 'Budi Pembeli',
        'customer_email' => 'budi@example.com',
        'customer_phone' => '081234567890',
        'shipping_address' => 'Jl. Kopi No. 1, Bandar Lampung',
        'city' => 'Bandar Lampung',
        'province' => 'Lampung',
        'postal_code' => '35141',
    ], $overrides);
}

function configureMidtransTest(?string $serverKey, string $simulation = '0', bool $production = false): void
{
    Setting::updateOrCreate(['key' => 'midtrans_server_key'], [
        'value' => $serverKey ?? '',
        'group' => 'payment',
        'type' => 'password',
        'label' => 'Midtrans Server Key',
    ]);
    Setting::updateOrCreate(['key' => 'midtrans_simulation'], [
        'value' => $simulation,
        'group' => 'payment',
        'type' => 'boolean',
        'label' => 'Mode Simulasi',
    ]);
    Setting::updateOrCreate(['key' => 'midtrans_is_production'], [
        'value' => $production ? '1' : '0',
        'group' => 'payment',
        'type' => 'boolean',
        'label' => 'Mode Produksi',
    ]);

    config([
        'services.midtrans.server_key' => $serverKey,
        'services.midtrans.simulation' => null,
        'services.midtrans.is_production' => $production,
    ]);

    app(SettingService::class)->clearCache();
}

test('public catalog lists only active products and supports filters', function () {
    $active = makeCatalogTestProduct([
        'name' => 'Robusta Lampung Aktif',
        'sku' => 'RB-LPG-ACT',
        'category' => 'Green Bean',
        'origin' => 'Lampung Barat',
        'is_featured' => true,
    ]);
    $roasted = makeCatalogTestProduct([
        'name' => 'Robusta Roasted Aktif',
        'sku' => 'RB-RST-ACT',
        'category' => 'Roasted',
        'origin' => 'Aceh Tengah',
        'price' => 120000,
    ]);
    $inactive = makeCatalogTestProduct([
        'name' => 'Robusta Nonaktif',
        'sku' => 'RB-NON-ACT',
        'is_active' => false,
    ]);
    makeCatalogTestProduct([
        'name' => 'Robusta Terkait',
        'sku' => 'RB-REL-ACT',
        'category' => 'Green Bean',
    ]);

    $this->get(route('public.catalog.index'))
        ->assertOk()
        ->assertSee('Robusta Lampung Aktif')
        ->assertSee('Robusta Roasted Aktif')
        ->assertDontSee('Robusta Nonaktif')
        ->assertSee('lp-product-card', false)
        ->assertSee($active->slug, false)
        // Hero menampilkan gambaran umum rantai pasok (bukan detail produk).
        ->assertSee('lp-hero-journey', false)
        ->assertSee('Alur rantai pasok kopi COFTRACE')
        ->assertSee('Prosesor')
        ->assertSee('Koperasi')
        // Node rantai umum punya kartu penjelasan saat hover/fokus.
        ->assertSee('lp-hero-journey-tip', false)
        ->assertSee('Asal kebun kopi')
        // Setelah Koperasi bercabang ke empat saluran konsumen.
        ->assertSee('Konsumen')
        ->assertSee('Roastery')
        ->assertSee('Coffee Shop')
        ->assertSee('Ekspor')
        ->assertSee('Retail')
        // Penjelasan metode pembayaran Midtrans.
        ->assertSee('E-wallet & QR')
        ->assertSee('GoPay')
        ->assertSee('BCA')
        ->assertSee('Visa');

    $this->get(route('public.catalog.index', ['category' => 'Roasted']))
        ->assertOk()
        ->assertSee('Robusta Roasted Aktif')
        ->assertDontSee('Robusta Lampung Aktif')
        ->assertDontSee('Robusta Nonaktif');

    $this->get(route('public.catalog.index', ['search' => 'Lampung']))
        ->assertOk()
        ->assertSee('Robusta Lampung Aktif')
        ->assertDontSee('Robusta Roasted Aktif');

    $this->get(route('public.catalog.show', $active->slug))
        ->assertOk()
        ->assertSee('Robusta Lampung Aktif')
        ->assertSee('Tambah ke Keranjang', false)
        ->assertSee('Robusta Terkait');

    $this->get(route('public.catalog.show', $inactive->slug))->assertNotFound();

    expect($roasted)->not->toBeNull();
});

test('home shows three featured products as one-per-row cards', function () {
    foreach (range(1, 4) as $i) {
        makeCatalogTestProduct([
            'name' => 'Unggulan ' . $i,
            'sku' => 'FEAT-' . $i,
            'is_featured' => true,
        ]);
    }

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Produk Unggulan')
        ->assertSee('lp-featured-row', false)
        ->assertSee('Unggulan 1');

    expect(substr_count($response->getContent(), 'lp-featured-row'))->toBe(3);
});

test('guests can manage the cart and stock limits are enforced', function () {
    $product = makeCatalogTestProduct([
        'name' => 'Robusta Keranjang',
        'quantity' => 5,
        'price' => 90000,
    ]);

    $this->post(route('public.cart.add', $product), ['quantity' => 2])
        ->assertRedirect()
        ->assertSessionHas('success');
    expect(session('catalog_cart')[$product->id] ?? null)->toBe(2);

    $this->get(route('public.cart.index'))
        ->assertOk()
        ->assertSee('Robusta Keranjang')
        ->assertSee('Rp 180.000');

    $this->patch(route('public.cart.update', $product), ['quantity' => 4])
        ->assertRedirect(route('public.cart.index'));
    expect(session('catalog_cart')[$product->id] ?? null)->toBe(4);

    $this->post(route('public.cart.add', $product), ['quantity' => 2])
        ->assertRedirect()
        ->assertSessionHas('error');
    expect(session('catalog_cart')[$product->id] ?? null)->toBe(4);

    $this->patch(route('public.cart.update', $product), ['quantity' => 0])
        ->assertRedirect(route('public.cart.index'));
    expect(session('catalog_cart')[$product->id] ?? null)->toBeNull();

    $this->post(route('public.cart.add', $product), ['quantity' => 1]);
    $this->delete(route('public.cart.remove', $product))
        ->assertRedirect(route('public.cart.index'));
    expect(session('catalog_cart')[$product->id] ?? null)->toBeNull();

    $this->post(route('public.cart.add', $product), ['quantity' => 1]);
    $this->delete(route('public.cart.clear'))
        ->assertRedirect(route('public.cart.index'));
    expect(session('catalog_cart'))->toBeEmpty();
});

test('simulation checkout reserves stock, marks paid, and releases stock on cancellation', function () {
    config(['services.midtrans.server_key' => null]);
    configureMidtransTest(null, '1');

    $product = makeCatalogTestProduct(['quantity' => 10, 'price' => 100000]);
    $this->post(route('public.cart.add', $product), ['quantity' => 3]);

    $response = $this->post(route('public.checkout.store'), checkoutCustomerPayload());
    $response->assertRedirect();

    $location = $response->headers->get('Location');
    expect($location)->toContain('/checkout/simulasi/');

    $order = CatalogOrder::query()->firstOrFail();
    expect($order->status)->toBe('pending')
        ->and($order->payment_status)->toBe('pending')
        ->and($order->payment_method)->toBe('simulation')
        ->and($order->subtotal)->toBe(300000)
        ->and($order->total)->toBe(300000)
        ->and($order->items()->count())->toBe(1)
        ->and($product->fresh()->quantity)->toBe(7)
        ->and(session('catalog_cart'))->toBeEmpty();

    $simulateUrl = route('public.checkout.simulate', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]);

    $this->get(route('public.checkout.simulate', ['order' => $order->code, 'token' => 'salah']))
        ->assertNotFound();
    $this->get($simulateUrl)
        ->assertOk()
        ->assertSee('Simulasi pembayaran pesanan')
        ->assertSee($order->code);

    $this->post(route('public.checkout.simulate.pay', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]))->assertRedirect(route('public.checkout.finish', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]));

    $order->refresh();
    expect($order->payment_status)->toBe('paid')
        ->and($order->status)->toBe('paid')
        ->and($order->paid_at)->not->toBeNull()
        ->and($product->fresh()->quantity)->toBe(7);

    $this->get(route('public.checkout.finish', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]))->assertOk()->assertSee('Pembayaran berhasil');

    $this->get(route('public.order.show', ['order' => $order->code, 'token' => 'salah']))
        ->assertNotFound();
    $this->get(route('public.order.show', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]))->assertOk()->assertSee($order->code);

    // Pesanan kedua: dibatalkan lewat simulasi, stok harus kembali tepat sekali.
    $this->post(route('public.cart.add', $product), ['quantity' => 2]);
    $this->post(route('public.checkout.store'), checkoutCustomerPayload([
        'customer_email' => 'kedua@example.com',
    ]))->assertRedirect();

    $second = CatalogOrder::query()->latest('id')->firstOrFail();
    expect($product->fresh()->quantity)->toBe(5);

    $cancelUrl = route('public.checkout.simulate.cancel', [
        'order' => $second->code,
        'token' => $second->access_token,
    ]);

    $this->post($cancelUrl)->assertRedirect();
    expect($product->fresh()->quantity)->toBe(7)
        ->and($second->fresh()->payment_status)->toBe('cancelled')
        ->and($second->fresh()->status)->toBe('cancelled')
        ->and($second->fresh()->stock_released_at)->not->toBeNull();

    $this->post($cancelUrl)->assertRedirect();
    expect($product->fresh()->quantity)->toBe(7);
});

test('midtrans snap checkout stores token and verified notifications settle the order', function () {
    $serverKey = 'SB-Mid-server-TESTKEY';
    configureMidtransTest($serverKey, '0');

    Http::fake([
        'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
            'token' => 'snap-token-123',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
        ], 201),
    ]);

    $product = makeCatalogTestProduct(['quantity' => 5, 'price' => 75000]);
    $this->post(route('public.cart.add', $product), ['quantity' => 2]);

    $this->post(route('public.checkout.store'), checkoutCustomerPayload())
        ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123');

    $order = CatalogOrder::query()->firstOrFail();
    expect($order->snap_token)->toBe('snap-token-123')
        ->and($order->snap_redirect_url)->toBe('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123')
        ->and($order->payment_method)->toBe('midtrans')
        ->and($order->payment_status)->toBe('pending')
        ->and($product->fresh()->quantity)->toBe(3);

    Http::assertSent(function ($request) use ($order) {
        return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            && $request['transaction_details']['order_id'] === $order->code
            && $request['transaction_details']['gross_amount'] === 150000
            && $request['item_details'][0]['price'] === 75000
            && $request['item_details'][0]['quantity'] === 2
            && $request->hasHeader('Authorization', 'Basic ' . base64_encode('SB-Mid-server-TESTKEY:'));
    });

    // Signature tidak valid ditolak.
    $this->postJson('/midtrans/notification', [
        'order_id' => $order->code,
        'status_code' => '200',
        'gross_amount' => '150000.00',
        'transaction_status' => 'settlement',
        'signature_key' => 'invalid-signature',
    ])->assertStatus(403);
    expect($order->fresh()->payment_status)->toBe('pending');

    // Jumlah tidak cocok ditolak meskipun signature valid.
    $mismatchPayload = [
        'order_id' => $order->code,
        'status_code' => '200',
        'gross_amount' => '1.00',
        'transaction_status' => 'settlement',
        'transaction_id' => 'trx-mismatch',
    ];
    $mismatchPayload['signature_key'] = hash('sha512', $order->code . '200' . '1.00' . $serverKey);
    $this->post('/midtrans/notification', $mismatchPayload)->assertStatus(400);
    expect($order->fresh()->payment_status)->toBe('pending');

    $payload = [
        'order_id' => $order->code,
        'status_code' => '200',
        'gross_amount' => '150000.00',
        'transaction_status' => 'settlement',
        'transaction_id' => 'trx-settled-1',
        'payment_type' => 'bank_transfer',
    ];
    $payload['signature_key'] = hash('sha512', $order->code . '200' . '150000.00' . $serverKey);

    $this->post('/midtrans/notification', $payload)->assertOk();
    $order->refresh();
    expect($order->payment_status)->toBe('paid')
        ->and($order->status)->toBe('paid')
        ->and($order->midtrans_transaction_id)->toBe('trx-settled-1')
        ->and($order->payment_method)->toBe('bank_transfer')
        ->and($order->paid_at)->not->toBeNull()
        ->and($product->fresh()->quantity)->toBe(3);

    // Notifikasi settlement ganda tidak mengurangi stok lagi.
    $this->post('/midtrans/notification', $payload)->assertOk();
    expect($product->fresh()->quantity)->toBe(3);

    // Order kedua kedaluwarsa: stok kembali dan idempoten.
    $this->post(route('public.cart.add', $product), ['quantity' => 2]);
    $this->post(route('public.checkout.store'), checkoutCustomerPayload([
        'customer_email' => 'expired@example.com',
    ]))->assertRedirect();
    $second = CatalogOrder::query()->latest('id')->firstOrFail();
    expect($product->fresh()->quantity)->toBe(1);

    $expirePayload = [
        'order_id' => $second->code,
        'status_code' => '407',
        'gross_amount' => '150000.00',
        'transaction_status' => 'expire',
        'transaction_id' => 'trx-expired-1',
    ];
    $expirePayload['signature_key'] = hash('sha512', $second->code . '407' . '150000.00' . $serverKey);

    $this->post('/midtrans/notification', $expirePayload)->assertOk();
    expect($product->fresh()->quantity)->toBe(3)
        ->and($second->fresh()->status)->toBe('expired')
        ->and($second->fresh()->payment_status)->toBe('expired');

    $this->post('/midtrans/notification', $expirePayload)->assertOk();
    expect($product->fresh()->quantity)->toBe(3);
});

test('finish page reconciles payment status from midtrans api when webhook cannot reach server', function () {
    $serverKey = 'SB-Mid-server-TESTKEY';
    configureMidtransTest($serverKey, '0');

    Http::fake([
        'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
            'token' => 'snap-token-recon',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-recon',
        ], 201),
    ]);

    $product = makeCatalogTestProduct(['quantity' => 5, 'price' => 50000]);
    $this->post(route('public.cart.add', $product), ['quantity' => 2]);
    $this->post(route('public.checkout.store'), checkoutCustomerPayload())->assertRedirect();

    $order = CatalogOrder::query()->firstOrFail();
    expect($order->payment_status)->toBe('pending');

    // Simulasikan pembayaran selesai di Snap sandbox, tetapi webhook tidak
    // dapat menjangkau localhost. API status Midtrans melaporkan settlement.
    Http::fake([
        'https://api.sandbox.midtrans.com/v2/' . $order->code . '/status' => Http::response([
            'status_code' => '200',
            'order_id' => $order->code,
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-recon-1',
            'payment_type' => 'credit_card',
            'fraud_status' => 'accept',
        ], 200),
    ]);

    $this->get(route('public.checkout.finish', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]))->assertOk()->assertSee('Pembayaran berhasil.');

    $order->refresh();
    expect($order->payment_status)->toBe('paid')
        ->and($order->status)->toBe('paid')
        ->and($order->midtrans_transaction_id)->toBe('trx-recon-1')
        ->and($order->paid_at)->not->toBeNull();

    Http::assertSent(function ($request) use ($order, $serverKey) {
        return $request->url() === 'https://api.sandbox.midtrans.com/v2/' . $order->code . '/status'
            && $request->hasHeader('Authorization', 'Basic ' . base64_encode($serverKey . ':'));
    });
});

test('midtrans api reconciliation ignores mismatched amount', function () {
    configureMidtransTest('SB-Mid-server-TESTKEY', '0');

    Http::fake([
        'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
            'token' => 'snap-token-mismatch',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-mismatch',
        ], 201),
    ]);

    $product = makeCatalogTestProduct(['quantity' => 5, 'price' => 40000]);
    $this->post(route('public.cart.add', $product), ['quantity' => 1]);
    $this->post(route('public.checkout.store'), checkoutCustomerPayload())->assertRedirect();

    $order = CatalogOrder::query()->firstOrFail();

    // Nominal tidak cocok: status tidak boleh berubah menjadi lunas.
    Http::fake([
        'https://api.sandbox.midtrans.com/v2/' . $order->code . '/status' => Http::response([
            'status_code' => '200',
            'order_id' => $order->code,
            'gross_amount' => '1.00',
            'transaction_status' => 'settlement',
        ], 200),
    ]);

    $this->get(route('public.order.show', [
        'order' => $order->code,
        'token' => $order->access_token,
    ]))->assertOk();

    expect($order->fresh()->payment_status)->toBe('pending');
});

test('admin can sync payment status from midtrans api', function () {
    configureMidtransTest('SB-Mid-server-TESTKEY', '0');

    Http::fake([
        'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
            'token' => 'snap-token-admin-sync',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-admin-sync',
        ], 201),
    ]);

    $product = makeCatalogTestProduct(['quantity' => 5, 'price' => 40000]);
    $this->post(route('public.cart.add', $product), ['quantity' => 1]);
    $this->post(route('public.checkout.store'), checkoutCustomerPayload())->assertRedirect();

    $order = CatalogOrder::query()->firstOrFail();

    // Admin menekan tombol sinkronisasi setelah Midtrans melaporkan settlement.
    Http::fake([
        'https://api.sandbox.midtrans.com/v2/' . $order->code . '/status' => Http::response([
            'status_code' => '200',
            'order_id' => $order->code,
            'gross_amount' => '40000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-admin-sync',
            'payment_type' => 'bank_transfer',
        ], 200),
    ]);

    $adminRole = Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);
    $admin = User::factory()->create(['role_id' => $adminRole->id]);

    $this->actingAs($admin)
        ->post(route('catalog-orders.sync', $order))
        ->assertRedirect(route('catalog-orders.show', $order))
        ->assertSessionHas('success');

    expect($order->fresh()->payment_status)->toBe('paid')
        ->and($order->fresh()->midtrans_transaction_id)->toBe('trx-admin-sync');
});

test('admin can view catalog orders, update status, and manage products', function () {
    $superAdminRole = Role::firstOrCreate(['slug' => 'super-admin'], ['name' => 'Super Admin']);
    $admin = User::factory()->create(['role_id' => $superAdminRole->id]);

    $product = makeCatalogTestProduct(['name' => 'Robusta Admin', 'quantity' => 10]);

    // Buat pesanan lewat alur keranjang + simulasi.
    configureMidtransTest(null, '1');
    $this->post(route('public.cart.add', $product), ['quantity' => 2]);
    $this->post(route('public.checkout.store'), checkoutCustomerPayload())->assertRedirect();
    $order = CatalogOrder::query()->firstOrFail();
    expect($product->fresh()->quantity)->toBe(8);

    $this->actingAs($admin)
        ->get(route('catalog-orders.index'))
        ->assertOk()
        ->assertSee($order->code)
        ->assertSee('Budi Pembeli');

    $this->actingAs($admin)
        ->get(route('catalog-orders.show', $order))
        ->assertOk()
        ->assertSee($order->code)
        ->assertSee('Robusta Admin')
        ->assertSee('Ubah Status');

    $this->actingAs($admin)
        ->put(route('catalog-orders.update', $order), [
            'status' => 'cancelled',
            'payment_status' => 'cancelled',
        ])
        ->assertRedirect(route('catalog-orders.show', $order));

    expect($order->fresh()->status)->toBe('cancelled')
        ->and($order->fresh()->payment_status)->toBe('cancelled')
        ->and($product->fresh()->quantity)->toBe(10);

    $this->actingAs($admin)
        ->get(route('products.index'))
        ->assertOk()
        ->assertSee('Robusta Admin');

    // Admin biasa dengan izin menu katalog boleh mengakses.
    $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
    $parent = Menu::firstOrCreate(['slug' => 'catalog'], [
        'name' => 'Katalog Produk',
        'order_no' => 6,
        'is_active' => true,
    ]);
    $productsMenu = Menu::firstOrCreate(['slug' => 'products.index'], [
        'parent_id' => $parent->id,
        'name' => 'Produk',
        'path' => 'products',
        'order_no' => 1,
        'is_active' => true,
    ]);
    $ordersMenu = Menu::firstOrCreate(['slug' => 'catalog-orders.index'], [
        'parent_id' => $parent->id,
        'name' => 'Pesanan',
        'path' => 'catalog-orders',
        'order_no' => 2,
        'is_active' => true,
    ]);

    foreach ([$parent, $productsMenu, $ordersMenu] as $menu) {
        DB::table('role_menu')->updateOrInsert(
            ['role_id' => $adminRole->id, 'menu_id' => $menu->id],
            [
                'can_create' => true,
                'can_read' => true,
                'can_update' => true,
                'can_delete' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    $regularAdmin = User::factory()->create(['role_id' => $adminRole->id]);

    $this->actingAs($regularAdmin)
        ->get(route('catalog-orders.index'))
        ->assertOk();

    $this->actingAs($regularAdmin)
        ->get(route('products.index'))
        ->assertOk();

    // User tanpa izin katalog ditolak.
    $otherRole = Role::firstOrCreate(['slug' => 'tanpa-katalog'], ['name' => 'Tanpa Katalog']);
    $otherUser = User::factory()->create(['role_id' => $otherRole->id]);

    $this->actingAs($otherUser)
        ->get(route('catalog-orders.index'))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->get(route('products.index'))
        ->assertForbidden();
});

test('cart service handles inactive or out-of-stock products', function () {
    $product = makeCatalogTestProduct(['quantity' => 2, 'is_active' => true]);
    $cart = app(CartService::class);

    expect($cart->isEmpty())->toBeTrue();

    $cart->add($product->id, 2);
    expect($cart->count())->toBe(2)
        ->and($cart->subtotal())->toBe($product->price * 2)
        ->and(count($cart->items()))->toBe(1);

    $product->update(['is_active' => false]);
    expect($cart->items())->toBe([])
        ->and($cart->isEmpty())->toBeTrue();

    $product->update(['is_active' => true, 'quantity' => 0]);
    $cart->clear();
    expect(fn () => $cart->add($product->id, 1))->toThrow(\Illuminate\Validation\ValidationException::class);
});
