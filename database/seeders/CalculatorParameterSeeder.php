<?php

namespace Database\Seeders;

use App\Models\CalculatorParameter;
use Illuminate\Database\Seeder;

class CalculatorParameterSeeder extends Seeder
{
    /**
     * Parameter master kalkulator dari audit Robusta.xlsx.
     * Idempoten: nilai yang sudah diubah admin tidak ditimpa saat seeder dijalankan ulang.
     */
    public function run(): void
    {
        $sourceWorkbook = 'Robusta.xlsx';

        $parameters = [
            // Konversi & default input
            ['code' => 'default_area_ha', 'name' => 'Luas lahan default', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'ha', 'value' => 1, 'source' => 'Input default', 'notes' => 'Nilai awal formulir; dapat diubah pengguna.'],
            ['code' => 'default_trees_per_ha', 'name' => 'Populasi pohon default', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'pohon/ha', 'value' => 1600, 'source' => 'Robusta B2 / Ceri merah B1', 'notes' => 'Rentang 1600–2000 pohon/ha.'],
            ['code' => 'default_ceri_per_tree_kg', 'name' => 'Produksi ceri per pohon default', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'kg/pohon', 'value' => 3.75, 'source' => 'Sheet3 B4/B3', 'notes' => '6.000 kg ceri/ha ÷ 1.600 pohon.'],
            ['code' => 'default_rendemen_percent', 'name' => 'Rendemen ideal default', 'category' => 'konversi', 'basis' => 'value', 'unit' => '%', 'value' => 20, 'source' => 'Greenbean B7/B10', 'notes' => 'Rasio 5:1 (20%).'],
            ['code' => 'rendemen_conservative_percent', 'name' => 'Rendemen konservatif', 'category' => 'konversi', 'basis' => 'value', 'unit' => '%', 'value' => 18.18, 'source' => 'Greenbean E6/E10', 'notes' => 'Rasio 5,5:1 (18,18%).'],
            ['code' => 'default_target_margin_percent', 'name' => 'Target margin default', 'category' => 'konversi', 'basis' => 'value', 'unit' => '%', 'value' => 10, 'source' => 'Robusta F41', 'notes' => 'Dapat diubah per skenario.'],
            ['code' => 'default_monthly_capacity_gb_kg', 'name' => 'Kapasitas produksi green bean per bulan', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'kg/bulan', 'value' => 2000, 'source' => 'Greenbean B108', 'notes' => 'Dasar alokasi overhead tetap per kg.'],
            ['code' => 'ceri_merah_multiplier', 'name' => 'Multiplier harga ceri merah', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'x', 'value' => 2, 'source' => 'Robusta C17 / Lampung C19', 'notes' => 'Harga ceri merah = asalan × multiplier; Sheet3 memakai 1,5 (dapat diubah).'],
            ['code' => 'ceri_reject_multiplier', 'name' => 'Multiplier harga ceri reject', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'x', 'value' => 0.5, 'source' => 'Robusta C19', 'notes' => 'Reject = setengah harga asalan.'],
            ['code' => 'rounding_step_rp', 'name' => 'Pembulatan harga ceri', 'category' => 'konversi', 'basis' => 'value', 'unit' => 'Rp', 'value' => 500, 'source' => 'Robusta D17:D19 / Lampung D19:D21', 'notes' => 'Pembulatan ke kelipatan terdekat.'],

            // Budidaya per ha per siklus
            ['code' => 'biaya_pemangkasan', 'name' => 'Pemangkasan (lepas panen & wiwilan)', 'category' => 'budidaya', 'basis' => 'per_ha_cycle', 'unit' => 'Rp/ha/siklus', 'value' => 1800000, 'source' => 'Ceri merah B15', 'notes' => '15 HOK × Rp120.000.'],
            ['code' => 'biaya_pemupukan', 'name' => 'Pemupukan berimbang', 'category' => 'budidaya', 'basis' => 'per_ha_cycle', 'unit' => 'Rp/ha/siklus', 'value' => 12500000, 'source' => 'Ceri merah B51', 'notes' => 'Kompos 2 ton + NPK 550 kg + KCl 150 kg + upah aplikasi.'],
            ['code' => 'biaya_penyiangan_rorak', 'name' => 'Penyiangan gulma & perawatan rorak', 'category' => 'budidaya', 'basis' => 'per_ha_cycle', 'unit' => 'Rp/ha/siklus', 'value' => 2880000, 'source' => 'Ceri merah B67', 'notes' => '24 HOK × Rp120.000.'],
            ['code' => 'biaya_pht', 'name' => 'Pengendalian hama & penyakit terpadu (PHT)', 'category' => 'budidaya', 'basis' => 'per_ha_cycle', 'unit' => 'Rp/ha/siklus', 'value' => 2400000, 'source' => 'Ceri merah B88', 'notes' => 'Perangkap PBKo + sanitasi + Beauveria.'],
            ['code' => 'biaya_penyusutan_alat', 'name' => 'Penyusutan alat & lainnya', 'category' => 'budidaya', 'basis' => 'per_ha_cycle', 'unit' => 'Rp/ha/siklus', 'value' => 1420000, 'source' => 'Sheet3 D13', 'notes' => 'Gunting pangkas, parang, tangki semprot, dll.'],

            // Panen per kg ceri
            ['code' => 'upah_petik_merah', 'name' => 'Upah petik merah selektif', 'category' => 'panen', 'basis' => 'per_kg_ceri', 'unit' => 'Rp/kg ceri', 'value' => 4500, 'source' => 'Sheet3 E17', 'notes' => '218 HOK per musim panen pada 6.000 kg ceri.'],
            ['code' => 'angkut_sortir_awal', 'name' => 'Angkut kebun & sortir awal', 'category' => 'panen', 'basis' => 'per_kg_ceri', 'unit' => 'Rp/kg ceri', 'value' => 1000, 'source' => 'Sheet3 E18 / Ceri merah B115', 'notes' => 'Jasa pikul Rp600 + sortir awal Rp400 per kg ceri.'],

            // Pascapanen & pengolahan
            ['code' => 'sortasi_rambang', 'name' => 'Sortasi rambang & pencucian awal', 'category' => 'pascapanen', 'basis' => 'per_kg_ceri', 'unit' => 'Rp/kg ceri', 'value' => 300, 'source' => 'Greenbean B57/F32', 'notes' => 'Rp1.500/kg GB pada rasio 5:1.'],
            ['code' => 'penjemuran', 'name' => 'Tenaga kerja penjemuran & perawatan para-para', 'category' => 'pascapanen', 'basis' => 'per_kg_ceri', 'unit' => 'Rp/kg ceri', 'value' => 600, 'source' => 'Greenbean S74/F33', 'notes' => 'Rp3.000/kg GB pada rasio 5:1.'],
            ['code' => 'hulling_grading', 'name' => 'Jasa hulling & grading ayakan', 'category' => 'pascapanen', 'basis' => 'per_kg_gb', 'unit' => 'Rp/kg GB', 'value' => 1500, 'source' => 'Greenbean I94/F34', 'notes' => 'Rp1.000 hulling + Rp500 grading.'],
            ['code' => 'sortasi_manual', 'name' => 'Sortasi manual (hand picking)', 'category' => 'pascapanen', 'basis' => 'per_kg_ceri', 'unit' => 'Rp/kg ceri', 'value' => 500, 'source' => 'Greenbean D103/F35', 'notes' => 'Rp2.500/kg GB pada rasio 5:1 (Rp120.000 ÷ 48 kg).'],
            ['code' => 'kemasan_simpan', 'name' => 'Kemasan simpan (inner plastik + karung goni)', 'category' => 'pascapanen', 'basis' => 'per_kg_gb', 'unit' => 'Rp/kg GB', 'value' => 1500, 'source' => 'Greenbean F36', 'notes' => 'Biaya tetap per kg green bean.'],

            // Operasional tetap per bulan
            ['code' => 'opex_penyusutan', 'name' => 'Penyusutan peralatan & fasilitas', 'category' => 'operasional', 'basis' => 'per_month', 'unit' => 'Rp/bulan', 'value' => 2400000, 'source' => 'Greenbean F111', 'notes' => 'Rp1.200/kg pada kapasitas 2.000 kg/bulan.'],
            ['code' => 'opex_utilitas', 'name' => 'Utilitas listrik, air & bahan bakar', 'category' => 'operasional', 'basis' => 'per_month', 'unit' => 'Rp/bulan', 'value' => 1200000, 'source' => 'Greenbean F113', 'notes' => 'Rp600/kg pada kapasitas 2.000 kg/bulan.'],
            ['code' => 'opex_mutu', 'name' => 'Pengujian mutu & sampel (QC)', 'category' => 'operasional', 'basis' => 'per_month', 'unit' => 'Rp/bulan', 'value' => 1000000, 'source' => 'Greenbean F115', 'notes' => 'Roasting sampel, cupping, label traceability.'],
            ['code' => 'opex_administrasi', 'name' => 'Administrasi, pencatatan & biaya tak terduga', 'category' => 'operasional', 'basis' => 'per_month', 'unit' => 'Rp/bulan', 'value' => 1400000, 'source' => 'Greenbean F117', 'notes' => 'Rp700/kg pada kapasitas 2.000 kg/bulan.'],

            // Pasar & kurs
            ['code' => 'default_london_price_usd_per_kg', 'name' => 'Harga London default', 'category' => 'pasar', 'basis' => 'currency', 'unit' => 'USD/kg', 'value' => 2.666, 'source' => 'Greenbean B2', 'notes' => 'Fallback bila data harga acuan global belum tersedia.'],
            ['code' => 'default_exchange_rate_idr_usd', 'name' => 'Kurs default IDR/USD', 'category' => 'pasar', 'basis' => 'currency', 'unit' => 'Rp/USD', 'value' => 18417, 'source' => 'Greenbean D2', 'notes' => 'Fallback bila data kurs belum tersedia.'],
            ['code' => 'default_differential_usd_per_kg', 'name' => 'Differential default', 'category' => 'pasar', 'basis' => 'currency', 'unit' => 'USD/kg', 'value' => 0.8, 'source' => 'Greenbean E2', 'notes' => 'Differential +US$ per kg (E2=0,8; E3=1,5).'],
            ['code' => 'default_greenbean_price_per_kg', 'name' => 'Asumsi harga green bean', 'category' => 'pasar', 'basis' => 'currency', 'unit' => 'Rp/kg GB', 'value' => 70000, 'source' => 'Greenbean B26', 'notes' => 'Dipakai untuk implikasi harga ceri dari harga green bean.'],

            // Distribusi nilai
            ['code' => 'collector_fee_per_kg_ceri', 'name' => 'Jasa angkut/penanganan kolektor', 'category' => 'distribusi', 'basis' => 'per_kg_ceri', 'unit' => 'Rp/kg ceri', 'value' => 500, 'source' => 'Grafik E9', 'notes' => 'Porsi kolektor di dalam harga ceri yang dibayarkan prosesor.'],
            ['code' => 'koperasi_profit_share_percent', 'name' => 'Bagi hasil koperasi dari margin', 'category' => 'distribusi', 'basis' => 'value', 'unit' => '%', 'value' => 20, 'source' => 'Asumsi COFTRACE (dapat diubah)', 'notes' => 'Menggantikan angka statis 50.000 pada sheet Grafik H6 yang tidak konsisten.'],
        ];

        foreach ($parameters as $index => $p) {
            $existing = CalculatorParameter::where('code', $p['code'])->first();
            if ($existing) {
                // Perbarui metadata tanpa menimpa nilai yang sudah dikelola admin.
                $existing->update([
                    'name' => $p['name'],
                    'category' => $p['category'],
                    'basis' => $p['basis'],
                    'unit' => $p['unit'],
                    'source' => $p['source'],
                    'notes' => $p['notes'],
                    'sort_order' => $index + 1,
                ]);
                continue;
            }

            CalculatorParameter::create([
                'code' => $p['code'],
                'name' => $p['name'],
                'category' => $p['category'],
                'basis' => $p['basis'],
                'unit' => $p['unit'],
                'value_type' => 'decimal',
                'current_value' => $p['value'],
                'source' => $p['source'],
                'effective_date' => now()->toDateString(),
                'is_active' => true,
                'sort_order' => $index + 1,
                'notes' => $p['notes'],
            ]);
        }
    }
}
