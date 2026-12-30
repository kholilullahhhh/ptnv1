<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CalculatorScenarioExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(
        protected $scenario,
        protected array $result,
        protected $snapshot = null
    ) {}

    public function array(): array
    {
        $rows = [];
        $r = $this->result;
        $s = $r['sections'] ?? [];

        $rows[] = ['IDENTITAS', $this->scenario->name . ' (' . $this->scenario->code . ')', '', 'Formula ' . ($r['formula_version'] ?? '-') . ' | Snapshot v' . ($this->snapshot?->version ?? '-')];
        $rows[] = ['Dibuat', $this->scenario->creator?->name ?? '-', '', $this->scenario->last_calculated_at?->format('d/m/Y H:i') ?? '-'];

        $rows[] = ['RINGKASAN', 'Biaya budidaya / kg ceri', $r['summary']['total_farm_cost_per_kg_ceri'] ?? 0, 'Rp/kg ceri'];
        $rows[] = ['RINGKASAN', 'Harga ceri merah', $r['summary']['harga_ceri_merah'] ?? 0, 'Rp/kg ceri'];
        $rows[] = ['RINGKASAN', 'HPP / kg green bean', $r['summary']['hpp_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['RINGKASAN', 'Harga jual / kg green bean', $r['summary']['selling_price_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['RINGKASAN', 'Laba bulanan', $r['summary']['profit_monthly'] ?? 0, 'Rp'];
        $rows[] = ['RINGKASAN', 'BEP unit', $r['summary']['bep_units_kg'] ?? 0, 'kg GB'];
        $rows[] = ['RINGKASAN', 'Omzet BEP', $r['summary']['bep_revenue'] ?? 0, 'Rp'];

        foreach (($s['cultivation']['items'] ?? []) as $item) {
            $rows[] = ['BIAYA BUDIDAYA', $item['name'], $item['per_kg_ceri'] ?? 0, 'Rp/kg ceri (total ' . ($item['total_amount'] ?? 0) . ')'];
        }
        $rows[] = ['BIAYA BUDIDAYA', 'Subtotal pra-panen', $s['cultivation']['pre_harvest_per_kg_ceri'] ?? 0, 'Rp/kg ceri'];
        $rows[] = ['BIAYA BUDIDAYA', 'Subtotal panen', $s['cultivation']['harvest_per_kg_ceri'] ?? 0, 'Rp/kg ceri'];
        $rows[] = ['BIAYA BUDIDAYA', 'Premi/persentase', $s['cultivation']['premium_per_kg_ceri'] ?? 0, 'Rp/kg ceri'];
        $rows[] = ['BIAYA BUDIDAYA', 'Total biaya per kg ceri', $s['cultivation']['total_cost_per_kg_ceri'] ?? 0, 'Rp/kg ceri'];

        $rows[] = ['HARGA CERI', 'Ceri asalan', $s['ceri_price']['asalan_price'] ?? 0, 'Rp/kg'];
        $rows[] = ['HARGA CERI', 'Ceri merah', $s['ceri_price']['ceri_merah_price'] ?? 0, 'Rp/kg'];
        $rows[] = ['HARGA CERI', 'Ceri reject', $s['ceri_price']['ceri_reject_price'] ?? 0, 'Rp/kg'];

        $rows[] = ['PRODUKSI GB', 'Rendemen ideal', $s['production']['rendemen_percent'] ?? 0, '% (rasio ' . round($s['production']['rendemen_ratio'] ?? 0, 3) . ':1)'];
        $rows[] = ['PRODUKSI GB', 'Bahan baku per kg GB', $s['production']['raw_material_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        foreach (($s['production']['items'] ?? []) as $item) {
            $rows[] = ['PROSES', $item['name'], $item['per_kg_gb'] ?? 0, 'Rp/kg GB'];
        }
        $rows[] = ['PRODUKSI GB', 'Overhead tetap per kg GB', $s['production']['overhead_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['PRODUKSI GB', 'Total biaya proses per kg GB', $s['production']['processing_total_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['PRODUKSI GB', 'HPP per kg GB', $s['production']['hpp_per_kg_gb'] ?? 0, 'Rp/kg GB'];

        $comp = $s['rendemen_comparison'] ?? [];
        $rows[] = ['RENDEMEN', 'HPP ideal', $comp['ideal']['hpp_per_kg_gb'] ?? 0, 'Rendemen ' . ($comp['ideal']['rendemen_percent'] ?? '-') . '%'];
        $rows[] = ['RENDEMEN', 'HPP konservatif', $comp['conservative']['hpp_per_kg_gb'] ?? 0, 'Rendemen ' . ($comp['conservative']['rendemen_percent'] ?? '-') . '%'];
        $rows[] = ['RENDEMEN', 'Selisih HPP', $comp['difference']['hpp_per_kg_gb'] ?? 0, 'Rp/kg GB'];

        $rows[] = ['HPP & HARGA JUAL', 'Target margin', $s['hpp']['target_margin_percent'] ?? 0, '%'];
        $rows[] = ['HPP & HARGA JUAL', 'Nominal margin', $s['hpp']['margin_amount'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['HPP & HARGA JUAL', 'Harga jual', $s['hpp']['selling_price_per_kg_gb'] ?? 0, 'Rp/kg GB'];

        $pb = $s['profit_bep'] ?? [];
        $rows[] = ['PROFIT & BEP', 'Biaya variabel per kg GB', $pb['variable_cost_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['PROFIT & BEP', 'Contribution margin per kg GB', $pb['contribution_margin_per_kg_gb'] ?? 0, 'Rp/kg GB'];
        $rows[] = ['PROFIT & BEP', 'Biaya tetap per bulan', $pb['fixed_cost_per_month'] ?? 0, 'Rp'];
        $rows[] = ['PROFIT & BEP', 'Volume bulanan', $pb['monthly_volume_kg'] ?? 0, 'kg GB'];
        $rows[] = ['PROFIT & BEP', 'BEP unit', $pb['bep_units_kg'] ?? 0, 'kg GB'];
        $rows[] = ['PROFIT & BEP', 'Omzet', $pb['revenue'] ?? 0, 'Rp'];
        $rows[] = ['PROFIT & BEP', 'Total biaya', $pb['total_cost'] ?? 0, 'Rp'];
        $rows[] = ['PROFIT & BEP', 'Laba bulanan', $pb['profit_monthly'] ?? 0, 'Rp'];
        $rows[] = ['PROFIT & BEP', 'Laba tahunan', $pb['profit_annual'] ?? 0, 'Rp'];
        $rows[] = ['PROFIT & BEP', 'Status', $pb['status'] ?? '-', ''];

        $dist = $s['distribution'] ?? [];
        foreach (($dist['components'] ?? []) as $component) {
            $rows[] = ['DISTRIBUSI NILAI', $component['label'], $component['amount'] ?? 0, number_format((float) ($component['percent'] ?? 0), 2) . '% dari harga jual'];
        }
        $rows[] = ['DISTRIBUSI NILAI', 'Basis', $dist['basis'] ?? '-', ''];
        $rows[] = ['DISTRIBUSI NILAI', 'Total nilai', $dist['total_value_per_kg_gb'] ?? 0, 'Rp/kg GB'];

        $market = $s['market_reference'] ?? [];
        $rows[] = ['HARGA ACUAN', 'London USD/kg', $market['london_price_usd_per_kg'] ?? 0, ($market['price_unit'] ?? 'kg')];
        $rows[] = ['HARGA ACUAN', 'Kurs IDR/USD', $market['kurs'] ?? 0, ''];
        $rows[] = ['HARGA ACUAN', 'Harga acuan idikatif', $market['reference_price_idr_per_kg'] ?? 0, 'Rp/kg'];
        $rows[] = ['HARGA ACUAN', 'Selisih vs harga jual', $market['difference_vs_selling_price'] ?? 0, 'Rp/kg'];

        foreach (($r['warnings'] ?? []) as $warning) {
            $rows[] = ['PERINGATAN', $warning, '', ''];
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Bagian', 'Komponen', 'Nilai', 'Keterangan'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '183D2B']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Kalkulator Kopi';
    }
}
