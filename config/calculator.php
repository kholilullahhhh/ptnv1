<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Versi Formula Kalkulator Perdagangan Kopi
    |--------------------------------------------------------------------------
    | Disimpan pada setiap skenario, hasil, dan snapshot agar hasil lama tetap
    | dapat ditelusuri meskipun rumus atau parameter berubah.
    */
    'formula_version' => '1.0',

    /*
    |--------------------------------------------------------------------------
    | Batas kapasitas produksi bulanan (kg green bean)
    |--------------------------------------------------------------------------
    */
    'lb_per_kg' => 2.20462,

    'modules' => [
        'full' => 'Kalkulator Lengkap',
        'cultivation' => 'Biaya Budidaya',
        'ceri-price' => 'Harga Ceri',
        'production' => 'Produksi Green Bean',
        'hpp' => 'HPP & Harga Jual',
        'profit-bep' => 'Profit & BEP',
        'distribution' => 'Distribusi Nilai',
    ],

    'distribution_basis' => 'Persentase dihitung terhadap harga jual per kg green bean (nilai akhir rantai pasok).',
];
