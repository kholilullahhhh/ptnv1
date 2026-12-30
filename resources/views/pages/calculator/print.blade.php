<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak — {{ $scenario->code }}</title>
    <style>
        :root { --forest: #183D2B; --coffee: #6F4E37; --cream: #F5F0E8; --bg: #FAF9F6; --dark: #382015; --muted: #7A6A5F; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--dark); font-family: 'Inter', 'Segoe UI', sans-serif; font-size: 13px; }
        h1, h2, h3 { font-family: Georgia, 'Times New Roman', serif; color: var(--forest); margin: 0; }
        .toolbar { position: sticky; top: 0; background: #fff; border-bottom: 1px solid #E0D7CA; padding: 10px 24px; display: flex; justify-content: space-between; align-items: center; gap: 12px; z-index: 5; }
        .toolbar button { background: var(--forest); color: var(--cream); border: 0; border-radius: 8px; padding: 8px 16px; font-weight: 600; cursor: pointer; }
        .toolbar a { color: var(--coffee); text-decoration: none; font-weight: 600; }
        .sheet { max-width: 980px; margin: 24px auto; background: #fff; padding: 32px 38px; border-radius: 16px; box-shadow: 0 16px 40px -30px rgba(56,32,21,.5); }
        .brand { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--coffee); font-weight: 700; }
        .header { border-bottom: 3px solid var(--coffee); padding-bottom: 14px; margin-bottom: 18px; }
        .meta { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .meta td { padding: 3px 8px 3px 0; font-size: 12px; }
        .meta .label { color: var(--muted); width: 130px; }
        h2 { font-size: 17px; margin: 22px 0 8px; padding-bottom: 4px; border-bottom: 2px solid var(--forest); }
        .summary { width: 100%; border-collapse: separate; border-spacing: 8px; margin: 0 -8px 8px; }
        .summary td { width: 33.33%; border: 1px solid #E0D7CA; padding: 12px; background: var(--bg); border-radius: 12px; vertical-align: top; }
        .summary .lbl { font-size: 10px; text-transform: uppercase; color: var(--muted); letter-spacing: .5px; }
        .summary .val { font-size: 18px; font-weight: 700; color: var(--forest); margin-top: 3px; font-family: Georgia, serif; }
        .summary .sub { font-size: 11px; color: var(--muted); margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; margin: 6px 0 12px; }
        table.data th { background: var(--forest); color: var(--cream); font-size: 10px; text-transform: uppercase; letter-spacing: .5px; padding: 7px 8px; text-align: left; }
        table.data td { padding: 6px 8px; border-bottom: 1px solid #EDE6DC; font-size: 12px; vertical-align: top; }
        table.data tr.total td { background: var(--cream); font-weight: 700; border-top: 1px solid var(--forest); }
        .num { text-align: right; white-space: nowrap; }
        .note { font-size: 11px; color: var(--muted); margin: 4px 0 10px; }
        .warning { background: #FEF3C7; border: 1px solid #F59E0B; padding: 8px 12px; border-radius: 8px; font-size: 12px; margin-bottom: 12px; }
        .footer { margin-top: 24px; border-top: 1px solid #E0D7CA; padding-top: 10px; font-size: 10px; color: var(--muted); word-break: break-all; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .sheet { box-shadow: none; border-radius: 0; margin: 0; padding: 0; max-width: none; }
        }
    </style>
</head>
<body>
@php
    $s = $result['sections'] ?? [];
    $sm = $result['summary'] ?? [];
    $c = $s['cultivation'] ?? [];
    $cp = $s['ceri_price'] ?? [];
    $p = $s['production'] ?? [];
    $comp = $s['rendemen_comparison'] ?? [];
    $h = $s['hpp'] ?? [];
    $pb = $s['profit_bep'] ?? [];
    $d = $s['distribution'] ?? [];
    $mr = $s['market_reference'] ?? [];
@endphp
<div class="toolbar">
    <a href="{{ route('calculator.scenarios.show', $scenario->id) }}">← Kembali ke Detail Skenario</a>
    <button type="button" onclick="window.print()">Cetak Sekarang</button>
</div>
<div class="sheet">
    <div class="header">
        <div class="brand">COFTRACE · Kalkulator Perdagangan Kopi</div>
        <h1>{{ $scenario->name }}</h1>
        <table class="meta">
            <tr><td class="label">Kode Skenario</td><td>: {{ $scenario->code }}</td><td class="label">Dibuat Oleh</td><td>: {{ $scenario->creator?->name ?? '-' }}</td></tr>
            <tr><td class="label">Formula / Snapshot</td><td>: v{{ $result['formula_version'] ?? '-' }} / Snapshot v{{ $snapshot?->version ?? '-' }}</td><td class="label">Tanggal Cetak</td><td>: {{ $printedAt?->format('d/m/Y H:i') ?? now()->format('d/m/Y H:i') }}</td></tr>
            <tr><td class="label">Komoditas / LOT</td><td>: {{ $scenario->commodity?->name ?? 'Umum' }} @if($scenario->lot) / {{ $scenario->lot->code }}@endif</td><td class="label">Keterangan</td><td>: {{ $scenario->description ?: '—' }}</td></tr>
        </table>
    </div>

    @if(! empty($result['warnings']))
        <div class="warning"><strong>Catatan validasi:</strong> {{ implode(' · ', $result['warnings']) }}</div>
    @endif

    <h2>Ringkasan Hasil</h2>
    <table class="summary">
        <tr>
            <td><div class="lbl">Biaya Budidaya / kg Ceri</div><div class="val">{{ calc_rp($sm['total_farm_cost_per_kg_ceri'] ?? 0) }}</div><div class="sub">Total per ha {{ calc_rp($c['total_cost_per_ha'] ?? 0) }}</div></td>
            <td><div class="lbl">Harga Ceri Merah</div><div class="val">{{ calc_rp($sm['harga_ceri_merah'] ?? 0) }}</div><div class="sub">Asalan {{ calc_rp($sm['harga_ceri_asalan'] ?? 0) }} · Reject {{ calc_rp($sm['harga_ceri_reject'] ?? 0) }}</div></td>
            <td><div class="lbl">HPP / kg Green Bean</div><div class="val">{{ calc_rp($sm['hpp_per_kg_gb'] ?? 0) }}</div><div class="sub">Rasio {{ calc_num($p['rendemen_ratio'] ?? 0, 2) }}:1 ({{ calc_num($p['rendemen_percent'] ?? 0, 2) }}%)</div></td>
        </tr>
        <tr>
            <td><div class="lbl">Harga Jual / kg Green Bean</div><div class="val">{{ calc_rp($sm['selling_price_per_kg_gb'] ?? 0) }}</div><div class="sub">Margin {{ calc_num($h['actual_margin_percent'] ?? 0, 2) }}%</div></td>
            <td><div class="lbl">Laba Bulanan</div><div class="val">{{ calc_rp($sm['profit_monthly'] ?? 0) }}</div><div class="sub">Status: {{ $pb['status'] ?? '-' }} · Tahunan {{ calc_rp($pb['profit_annual'] ?? 0) }}</div></td>
            <td><div class="lbl">BEP Unit</div><div class="val">{{ isset($sm['bep_units_kg']) ? calc_num($sm['bep_units_kg'], 2) . ' kg' : 'Tidak tersedia' }}</div><div class="sub">Omzet BEP {{ calc_rp($sm['bep_revenue'] ?? 0) }}</div></td>
        </tr>
    </table>

    <h2>1. Biaya Budidaya &amp; Panen per kg Ceri</h2>
    <table class="data">
        <thead><tr><th>Aktivitas</th><th>Basis</th><th class="num">Kuantitas</th><th class="num">Satuan Biaya</th><th class="num">Per kg Ceri</th><th class="num">Total</th></tr></thead>
        <tbody>
            @foreach(($c['items'] ?? []) as $item)
                <tr>
                    <td>{{ $item['name'] }}</td><td>{{ $item['basis'] }}</td>
                    <td class="num">{{ calc_num($item['quantity'] ?? 0, 2) }} {{ $item['unit'] ?? '' }}</td>
                    <td class="num">{{ calc_rp($item['amount_per_unit'] ?? 0) }}</td>
                    <td class="num">{{ calc_rp($item['per_kg_ceri'] ?? 0, 2) }}</td>
                    <td class="num">{{ calc_rp($item['total_amount'] ?? 0) }}</td>
                </tr>
            @endforeach
            <tr class="total"><td colspan="4">Total Biaya Budidaya &amp; Panen</td><td class="num">{{ calc_rp($c['total_cost_per_kg_ceri'] ?? 0, 2) }}</td><td class="num">{{ calc_rp($c['total_cost_per_ha'] ?? 0) }}</td></tr>
        </tbody>
    </table>
    <div class="note">Produksi ceri: {{ calc_num($c['production_ceri_kg'] ?? 0, 2) }} kg ({{ calc_num($c['area_ha'] ?? 0, 2) }} ha × {{ calc_num($c['trees_per_ha'] ?? 0, 0) }} pohon × {{ calc_num($c['ceri_per_tree_kg'] ?? 0, 2) }} kg). Pra-panen {{ calc_rp($c['pre_harvest_per_kg_ceri'] ?? 0) }}/kg + panen {{ calc_rp($c['harvest_per_kg_ceri'] ?? 0) }}/kg + premi {{ calc_num($c['premium_percent'] ?? 0, 2) }}%.</div>

    <h2>2. Harga Ceri</h2>
    <table class="data">
        <thead><tr><th>Tipe</th><th class="num">Harga Mentah</th><th class="num">Multiplier</th><th class="num">Harga Berlaku</th></tr></thead>
        <tbody>
            <tr><td>Ceri Merah</td><td class="num">{{ calc_rp($cp['ceri_merah_raw'] ?? 0, 2) }}</td><td class="num">×{{ calc_num($cp['ceri_merah_multiplier'] ?? 0, 2) }}</td><td class="num"><strong>{{ calc_rp($cp['ceri_merah_price'] ?? 0) }}</strong></td></tr>
            <tr><td>Ceri Asalan</td><td class="num">{{ calc_rp($cp['asalan_raw'] ?? 0, 2) }}</td><td class="num">—</td><td class="num"><strong>{{ calc_rp($cp['asalan_price'] ?? 0) }}</strong></td></tr>
            <tr><td>Ceri Reject</td><td class="num">{{ calc_rp($cp['ceri_reject_raw'] ?? 0, 2) }}</td><td class="num">×{{ calc_num($cp['ceri_reject_multiplier'] ?? 0, 2) }}</td><td class="num"><strong>{{ calc_rp($cp['ceri_reject_price'] ?? 0) }}</strong></td></tr>
        </tbody>
    </table>

    <h2>3. Produksi Green Bean &amp; Perbandingan Rendemen</h2>
    <table class="data">
        <thead><tr><th>Komponen Biaya Proses</th><th>Basis</th><th class="num">Per kg GB</th></tr></thead>
        <tbody>
            <tr><td>Bahan baku ceri ({{ calc_num($p['rendemen_ratio'] ?? 0, 3) }} kg ceri × {{ calc_rp($p['ceri_price'] ?? 0) }})</td><td>per kg GB</td><td class="num">{{ calc_rp($p['raw_material_per_kg_gb'] ?? 0) }}</td></tr>
            @foreach(($p['items'] ?? []) as $item)
                <tr><td>{{ $item['name'] }}</td><td>{{ $item['basis'] }}</td><td class="num">{{ calc_rp($item['per_kg_gb'] ?? 0) }}</td></tr>
            @endforeach
            <tr><td>Overhead tetap teralokasi ({{ calc_rp($p['fixed_cost_per_month'] ?? 0) }} ÷ {{ calc_num($p['monthly_capacity_gb_kg'] ?? 0, 0) }} kg)</td><td>per kg GB</td><td class="num">{{ calc_rp($p['overhead_per_kg_gb'] ?? 0) }}</td></tr>
            <tr class="total"><td colspan="2">Total Biaya Proses + HPP</td><td class="num">{{ calc_rp($p['hpp_per_kg_gb'] ?? 0) }}</td></tr>
        </tbody>
    </table>
    <table class="data">
        <thead><tr><th>Perbandingan Rendemen</th><th class="num">Ideal {{ calc_num($comp['ideal']['rendemen_percent'] ?? 0, 2) }}%</th><th class="num">Konservatif {{ calc_num($comp['conservative']['rendemen_percent'] ?? 0, 2) }}%</th><th class="num">Selisih</th></tr></thead>
        <tbody>
            <tr><td>Rasio konversi</td><td class="num">{{ calc_num($comp['ideal']['rendemen_ratio'] ?? 0, 3) }}:1</td><td class="num">{{ calc_num($comp['conservative']['rendemen_ratio'] ?? 0, 3) }}:1</td><td class="num">{{ calc_num($comp['difference']['ratio_difference'] ?? 0, 3) }}</td></tr>
            <tr><td>Bahan baku / kg GB</td><td class="num">{{ calc_rp($comp['ideal']['raw_material_per_kg_gb'] ?? 0) }}</td><td class="num">{{ calc_rp($comp['conservative']['raw_material_per_kg_gb'] ?? 0) }}</td><td class="num">{{ calc_rp($comp['difference']['raw_material_per_kg_gb'] ?? 0) }}</td></tr>
            <tr><td>Biaya proses / kg GB</td><td class="num">{{ calc_rp($comp['ideal']['processing_total_per_kg_gb'] ?? 0) }}</td><td class="num">{{ calc_rp($comp['conservative']['processing_total_per_kg_gb'] ?? 0) }}</td><td class="num">{{ calc_rp($comp['difference']['processing_total_per_kg_gb'] ?? 0) }}</td></tr>
            <tr class="total"><td>HPP / kg GB</td><td class="num">{{ calc_rp($comp['ideal']['hpp_per_kg_gb'] ?? 0) }}</td><td class="num">{{ calc_rp($comp['conservative']['hpp_per_kg_gb'] ?? 0) }}</td><td class="num">{{ calc_rp($comp['difference']['hpp_per_kg_gb'] ?? 0) }}</td></tr>
        </tbody>
    </table>
    @if(! empty($comp['notes']))<div class="note">{{ $comp['notes'] }}</div>@endif

    <h2>4. HPP &amp; Harga Jual</h2>
    <table class="data">
        <tbody>
            <tr><td>HPP per kg Green Bean</td><td class="num">{{ calc_rp($h['hpp_per_kg_gb'] ?? 0) }}</td></tr>
            <tr><td>Target margin ({{ calc_num($h['target_margin_percent'] ?? 0, 2) }}%)</td><td class="num">{{ calc_rp($h['margin_amount'] ?? 0) }}</td></tr>
            <tr class="total"><td>Harga Jual per kg Green Bean</td><td class="num">{{ calc_rp($h['selling_price_per_kg_gb'] ?? 0) }}</td></tr>
        </tbody>
    </table>

    <h2>5. Profit &amp; Break Even Point</h2>
    <table class="data">
        <tbody>
            <tr><td>Harga jual per kg GB</td><td class="num">{{ calc_rp($pb['selling_price_per_kg_gb'] ?? 0) }}</td></tr>
            <tr><td>Biaya variabel per kg GB</td><td class="num">{{ calc_rp($pb['variable_cost_per_kg_gb'] ?? 0) }}</td></tr>
            <tr><td>Contribution margin per kg GB</td><td class="num">{{ calc_rp($pb['contribution_margin_per_kg_gb'] ?? 0) }}</td></tr>
            <tr><td>Biaya tetap per bulan</td><td class="num">{{ calc_rp($pb['fixed_cost_per_month'] ?? 0) }}</td></tr>
            <tr><td>Volume produksi bulanan</td><td class="num">{{ calc_num($pb['monthly_volume_kg'] ?? 0, 2) }} kg</td></tr>
            <tr><td>BEP unit</td><td class="num">{{ isset($pb['bep_units_kg']) && $pb['bep_units_kg'] !== null ? calc_num($pb['bep_units_kg'], 2) . ' kg' : 'Tidak dapat dihitung' }}</td></tr>
            <tr><td>BEP omzet</td><td class="num">{{ calc_rp($pb['bep_revenue'] ?? 0) }}</td></tr>
            <tr><td>Omzet bulanan</td><td class="num">{{ calc_rp($pb['revenue'] ?? 0) }}</td></tr>
            <tr><td>Total biaya bulanan</td><td class="num">{{ calc_rp($pb['total_cost'] ?? 0) }}</td></tr>
            <tr class="total"><td>Laba bulanan (tahunan {{ calc_rp($pb['profit_annual'] ?? 0) }})</td><td class="num">{{ calc_rp($pb['profit_monthly'] ?? 0) }}</td></tr>
        </tbody>
    </table>

    <h2>6. Distribusi Nilai Rantai Pasok</h2>
    <div class="note">Basis: {{ $d['basis'] ?? '-' }}</div>
    <table class="data">
        <thead><tr><th>Aktor</th><th class="num">Nilai / kg GB</th><th class="num">Persentase</th><th>Definisi</th></tr></thead>
        <tbody>
            @foreach(($d['components'] ?? []) as $component)
                <tr>
                    <td><strong>{{ $component['label'] }}</strong></td>
                    <td class="num">{{ calc_rp($component['amount'] ?? 0, 2) }}</td>
                    <td class="num">{{ calc_num($component['percent'] ?? 0, 2) }}%</td>
                    <td>{{ $component['definition'] ?? '' }}</td>
                </tr>
            @endforeach
            <tr class="total"><td>Total</td><td class="num">{{ calc_rp($d['sum_amount'] ?? 0, 2) }}</td><td class="num">{{ calc_num($d['sum_percent'] ?? 0, 2) }}%</td><td></td></tr>
        </tbody>
    </table>

    <h2>7. Referensi Harga Acuan Global (Indikatif)</h2>
    <table class="data">
        <tbody>
            <tr><td>Harga London</td><td class="num">{{ calc_num($mr['london_price_usd_per_kg'] ?? 0, 3) }} USD / {{ $mr['price_unit'] ?? 'kg' }}</td></tr>
            <tr><td>Kurs IDR/USD</td><td class="num">{{ calc_num($mr['kurs'] ?? 0, 2) }}</td></tr>
            <tr><td>Harga acuan idikatif / kg GB</td><td class="num">{{ calc_rp($mr['reference_price_idr_per_kg'] ?? 0) }}</td></tr>
            <tr><td>Selisih terhadap harga jual skenario</td><td class="num">{{ calc_rp($mr['difference_vs_selling_price'] ?? 0) }}</td></tr>
            <tr><td>Sumber</td><td class="num">{{ $mr['source'] ?? $mr['price_formula_name'] ?? 'Parameter fallback' }}</td></tr>
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan oleh COFTRACE Kalkulator Perdagangan Kopi. Snapshot v{{ $snapshot?->version ?? '-' }} disimpan pada {{ $snapshot?->created_at?->format('d/m/Y H:i') ?? '-' }} dengan hash {{ $snapshot?->snapshot_hash ?? '-' }}.
        Seluruh angka dihitung dari input pengguna dan parameter master aktif; lihat docs/CALCULATOR_FORMULA_AUDIT.md untuk definisi rumus dan asumsi.
    </div>
</div>
</body>
</html>
