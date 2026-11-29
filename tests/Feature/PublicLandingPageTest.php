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
