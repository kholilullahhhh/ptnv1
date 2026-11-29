<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Laporan Ringkasan</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; color: #333; }
    h2 { margin-bottom: 4px; }
    .muted { color: #666; font-size: 11px; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
    th { background: #7367F0; color: #fff; }
  </style>
</head>
<body>
  <h2>Laporan Ringkasan Kopi</h2>
  <div class="muted">User: {{ $user->name }} ({{ $user->role->name ?? '-' }}) | Dicetak: {{ now()->format('d/m/Y H:i') }}</div>

  <table>
    <thead><tr><th>Metrik</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
    <tbody>
      <tr><td>Lahan</td><td>{{ $summary['lands'] }}</td><td>Terverifikasi: {{ $summary['lands_verified'] }}</td></tr>
      <tr><td>Lot</td><td>{{ $summary['lots'] }}</td><td>Total qty: {{ number_format($summary['lot_qty'],2) }} kg</td></tr>
      <tr><td>Penawaran</td><td>{{ $summary['offers'] }}</td><td>Accepted: {{ $summary['offers_accepted'] }}</td></tr>
      <tr><td>Transaksi</td><td>{{ $summary['transactions'] }}</td><td>Nilai: {{ number_format($summary['transaction_value'],2) }}</td></tr>
      <tr><td>Kontrak</td><td>{{ $summary['contracts'] }}</td><td>Aktif: {{ $summary['contracts_active'] }}</td></tr>
      <tr><td>Pembayaran</td><td>{{ $summary['payments'] }}</td><td>Terkonfirmasi: {{ number_format($summary['payments_confirmed'],2) }}</td></tr>
      <tr><td>Pergerakan Stok</td><td>{{ $summary['stock_movements'] }}</td><td></td></tr>
    </tbody>
  </table>

  <h3>Transaksi Terbaru</h3>
  <table>
    <thead><tr><th>Kode</th><th>Penjual</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
      @forelse($transactions as $t)
        <tr><td>{{ $t->code }}</td><td>{{ $t->seller->name ?? '-' }}</td><td>{{ $t->buyer->name ?? '-' }}</td><td>{{ number_format((float)$t->total_amount,2) }} {{ $t->currency }}</td><td>{{ $t->status }}</td></tr>
      @empty<tr><td colspan="5">Belum ada data.</td></tr>@endforelse
    </tbody>
  </table>

  <h3>Pembayaran Terbaru</h3>
  <table>
    <thead><tr><th>Kode</th><th>Jumlah</th><th>Status</th></tr></thead>
    <tbody>
      @forelse($payments as $p)
        <tr><td>{{ $p->code }}</td><td>{{ number_format((float)$p->amount,2) }} {{ $p->currency }}</td><td>{{ $p->status }}</td></tr>
      @empty<tr><td colspan="3">Belum ada data.</td></tr>@endforelse
    </tbody>
  </table>
</body>
</html>
