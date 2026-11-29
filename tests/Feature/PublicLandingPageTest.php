<?php

test('public landing page is accessible', function () {
    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee('From Origin to');
    $response->assertSee('Harga Acuan Global');
});

test('landing page shows login link for guest', function () {
    $response = $this->get('/');
    $response->assertOk();
    $response->assertSee(route('login'));
});

test('landing page renders workflow and benefits sections', function () {
    $response = $this->get('/');
    $response->assertOk();

    $response->assertSee('Alur Perdagangan');
    $response->assertSee('Proses terstruktur, dari registrasi hingga ekspor.');
    $response->assertSee('Registrasi & pendataan petani');
    $response->assertSee('Kontrak, pembayaran, pengiriman');
    $response->assertSee('<ol class="lp-step-list">', false);
    $response->assertSee('class="lp-story-img lp-workflow-img"', false);
    $response->assertDontSee('style="min-height:300px;"', false);

    $response->assertSee('Manfaat');
    $response->assertSee('Nilai nyata bagi setiap pelaku ekosistem.');
    $response->assertSee('<div class="lp-benefit">', false);
    $response->assertSee('Batas peran jelas: verifikasi, bukan transaksi.');
});
