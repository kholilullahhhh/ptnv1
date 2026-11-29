<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportSummaryExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(protected array $summary, protected $user) {}

    public function array(): array
    {
        $s = $this->summary;
        return [
            ['Lahan', $s['lands'], 'Terverifikasi: ' . $s['lands_verified']],
            ['Lot', $s['lots'], 'Total qty (kg): ' . number_format($s['lot_qty'], 2)],
            ['Penawaran', $s['offers'], 'Accepted: ' . $s['offers_accepted']],
            ['Transaksi', $s['transactions'], 'Nilai: ' . number_format($s['transaction_value'], 2)],
            ['Kontrak', $s['contracts'], 'Aktif: ' . $s['contracts_active']],
            ['Pembayaran', $s['payments'], 'Terkonfirmasi: ' . number_format($s['payments_confirmed'], 2)],
            ['Pergerakan Stok', $s['stock_movements'], ''],
        ];
    }

    public function headings(): array
    {
        return ['Metrik', 'Jumlah', 'Keterangan'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '7367F0']],
            ],
        ];
    }

    public function title(): string
    {
        return 'Ringkasan';
    }
}

