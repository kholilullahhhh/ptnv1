@extends('layouts/layoutMaster')

@section('title', 'Stok Gudang')

@section('content')
   <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
         <div>
            <h4 class="fw-bold mb-1"><span class="text-muted fw-light">Gudang /</span> Stok Gudang</h4>
            <p class="text-muted mb-0">Pantau stok fisik kopi per lot dan per lokasi penyimpanan.</p>
         </div>
         <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('lots.index') }}" class="btn btn-outline-primary">
               <i class="ri-archive-2-line me-1"></i>Stok Lot
            </a>
            <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
               <i class="ri-stack-line me-1"></i>Pergerakan Stok
            </a>
         </div>
      </div>

      <div class="alert alert-info d-flex gap-2 align-items-start">
         <i class="ri-information-line ri-lg"></i>
         <div>
            <strong>Stok bersifat read-only bagi petugas gudang.</strong>
            <div class="small mb-0">
               Stok hanya berubah melalui pergerakan sah (serah terima / penerimaan penawaran). Halaman ini
               digunakan untuk memantau ketersediaan, lokasi, dan stok yang sudah dipesan.
            </div>
         </div>
      </div>

      <div class="row g-4 mb-4">
         <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
               <div class="card-body">
                  <div class="avatar mb-3">
                     <div class="avatar-initial bg-label-primary rounded-3">
                        <i class="ri-inbox-archive-line ri-24px"></i>
                     </div>
                  </div>
                  <h5 class="mb-1">{{ number_format($summary['total_kg'], 2) }} kg</h5>
                  <p class="mb-0 text-muted">Total stok tercatat</p>
               </div>
            </div>
         </div>
         <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
               <div class="card-body">
                  <div class="avatar mb-3">
                     <div class="avatar-initial bg-label-success rounded-3">
                        <i class="ri-checkbox-circle-line ri-24px"></i>
                     </div>
                  </div>
                  <h5 class="mb-1">{{ number_format($summary['available_kg'], 2) }} kg</h5>
                  <p class="mb-0 text-muted">Tersedia (belum dipesan)</p>
               </div>
            </div>
         </div>
         <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
               <div class="card-body">
                  <div class="avatar mb-3">
                     <div class="avatar-initial bg-label-warning rounded-3">
                        <i class="ri-time-line ri-24px"></i>
                     </div>
                  </div>
                  <h5 class="mb-1">{{ number_format($summary['reserved_kg'], 2) }} kg</h5>
                  <p class="mb-0 text-muted">Dipesan / dialokasikan</p>
               </div>
            </div>
         </div>
         <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
               <div class="card-body">
                  <div class="avatar mb-3">
                     <div class="avatar-initial bg-label-info rounded-3">
                        <i class="ri-archive-2-line ri-24px"></i>
                     </div>
                  </div>
                  <h5 class="mb-1">{{ $summary['lot_count'] }} lot</h5>
                  <p class="mb-0 text-muted">{{ $summary['location_count'] }} lokasi penyimpanan</p>
               </div>
            </div>
         </div>
      </div>

      @if (!empty($byCommodity))
         <div class="card mb-4">
            <div class="card-header border-bottom">
               <h5 class="card-title mb-0"><i class="ri-pie-chart-line me-1"></i> Sebaran Stok per Komoditas</h5>
            </div>
            <div class="card-body">
               <div class="row g-3">
                  @foreach ($byCommodity as $row)
                     <div class="col-sm-6 col-xl-3">
                        <div class="border rounded p-3 h-100">
                           <div class="d-flex justify-content-between align-items-start mb-2">
                              <span class="fw-medium">{{ $row['label'] }}</span>
                              <span class="badge bg-label-primary">{{ number_format($row['total'], 2) }} kg</span>
                           </div>
                           <div class="small text-muted">
                              Dipesan: {{ number_format($row['reserved'], 2) }} kg ·
                              Tersedia: {{ number_format(max(0, $row['total'] - $row['reserved']), 2) }} kg
                           </div>
                        </div>
                     </div>
                  @endforeach
               </div>
            </div>
         </div>
      @endif

      <div class="card mb-4">
         <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title mb-0"><i class="ri-archive-stack-line me-1"></i> Stok Gudang per Klon</h5>
            <span class="badge bg-label-secondary">{{ $stokGudang->total() }} baris stok_gudang</span>
         </div>
         <div class="card-body">
            <p class="text-muted small mb-3">
               Agregat stok per klon, petani, dan kelompok. Nilai = harga × qty. Stok tetap read-only —
               perubahan hanya melalui pergerakan stok yang sah.
            </p>
            <div class="table-responsive">
               <table class="table table-hover align-middle">
                  <thead>
                     <tr>
                        <th>Klon</th>
                        <th>Petani</th>
                        <th>Kelompok</th>
                        <th>Lokasi</th>
                        <th class="text-end">Harga (Rp/kg)</th>
                        <th class="text-end">Qty (kg)</th>
                        <th class="text-end">Nilai (Rp)</th>
                        <th>Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($stokGudang as $row)
                        <tr>
                           <td class="fw-medium">{{ $row->klon->klon ?? '-' }}</td>
                           <td>{{ $row->petani->name ?? '-' }}</td>
                           <td>{{ $row->kelompok->name ?? '-' }}</td>
                           <td>{{ $row->lokasi ?: '-' }}</td>
                           <td class="text-end">{{ number_format((float) $row->harga, 2) }}</td>
                           <td class="text-end">{{ number_format((float) $row->qty, 2) }}</td>
                           <td class="text-end fw-medium">
                              {{ number_format((float) $row->harga * (float) $row->qty, 2) }}
                           </td>
                           <td><span class="badge bg-label-success">{{ $row->status }}</span></td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="8" class="text-center py-4 text-muted">
                              Belum ada stok_gudang tercatat.
                           </td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>

            {{ $stokGudang->withQueryString()->links() }}
         </div>
      </div>

      <div class="card">
         <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="card-title mb-0"><i class="ri-list-check-2 me-1"></i> Stok per Lot</h5>
            <span class="badge bg-label-secondary">{{ $stocks->total() }} baris stok</span>
         </div>
         <div class="card-body">
            <form method="GET" action="{{ route('warehouse.index') }}"
               class="d-flex flex-column flex-md-row gap-2 mb-3">
               <div class="input-group" style="max-width: 420px;">
                  <span class="input-group-text bg-label-secondary border-0"><i class="ri-search-line"></i></span>
                  <input type="search" name="search" class="form-control"
                     placeholder="Cari kode lot, pemilik, komoditas, atau lokasi..."
                     value="{{ request('search') }}" aria-label="Cari stok">
               </div>
               <button type="submit" class="btn btn-primary"><i class="ri-search-line me-1"></i> Cari</button>
               @if (request('search'))
                  <a href="{{ route('warehouse.index') }}" class="btn btn-outline-secondary">
                     <i class="ri-refresh-line me-1"></i> Reset
                  </a>
               @endif
            </form>

            <div class="table-responsive">
               <table class="table table-hover align-middle">
                  <thead>
                     <tr>
                        <th>Lot</th>
                        <th>Pemilik</th>
                        <th>Komoditas / Klon</th>
                        <th>Grade</th>
                        <th>Lokasi</th>
                        <th class="text-end">Stok (kg)</th>
                        <th class="text-end">Dipesan (kg)</th>
                        <th class="text-end">Tersedia (kg)</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($stocks as $stock)
                        @php
                           $quantity = (float) $stock->quantity_kg;
                           $reserved = (float) $stock->reserved_kg;
                           $available = max(0, $quantity - $reserved);
                        @endphp
                        <tr>
                           <td>
                              @if ($stock->lot)
                                 <a href="{{ route('lots.show', $stock->lot->id) }}" class="fw-bold">
                                    {{ $stock->lot->code }}
                                 </a>
                              @else
                                 <span class="text-muted">-</span>
                              @endif
                           </td>
                           <td>{{ $stock->owner->name ?? '-' }}</td>
                           <td>
                              {{ $stock->commodity->name ?? '-' }}
                              <div class="small text-muted">{{ $stock->variety->name ?? '-' }}</div>
                           </td>
                           <td>
                              @if ($stock->grade)
                                 <span class="badge bg-label-info">{{ $stock->grade->code }}</span>
                              @else
                                 <span class="text-muted">-</span>
                              @endif
                           </td>
                           <td>{{ $stock->location ?: '-' }}</td>
                           <td class="text-end">{{ number_format($quantity, 2) }}</td>
                           <td class="text-end">{{ number_format($reserved, 2) }}</td>
                           <td class="text-end fw-medium {{ $available > 0 ? 'text-success' : 'text-muted' }}">
                              {{ number_format($available, 2) }}
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="8" class="text-center py-4 text-muted">
                              Belum ada stok tercatat di gudang.
                           </td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>

            {{ $stocks->withQueryString()->links() }}
         </div>
      </div>

      <div class="col-12">
         <div class="card">
            <div class="card-header border-bottom">
               <h5 class="card-title mb-0"><i class="ri-truck-line me-1"></i> Penerimaan Hasil Olahan Prosesor</h5>
            </div>
            <div class="table-responsive">
               <table class="table table-hover align-middle mb-0">
                  <thead>
                     <tr>
                        <th>Kode</th>
                        <th>Prosesor</th>
                        <th>Jenis Proses</th>
                        <th>Lot Hasil</th>
                        <th class="text-end">Qty (kg)</th>
                        <th>Lokasi</th>
                        <th>Diterima</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($intakes as $intake)
                        <tr>
                           <td class="fw-bold">{{ $intake->code }}</td>
                           <td>{{ $intake->processing->processor->name ?? '-' }}</td>
                           <td>
                              @if ($intake->processing)
                                 <span class="badge bg-label-primary">{{ $intake->processing->process_type_label }}</span>
                              @else
                                 -
                              @endif
                           </td>
                           <td>{{ $intake->lot->code ?? '-' }}</td>
                           <td class="text-end">{{ number_format((float) $intake->quantity_kg, 2) }}</td>
                           <td>{{ $intake->location ?? '-' }}</td>
                           <td>{{ $intake->received_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="7" class="text-center py-4 text-muted">Belum ada penerimaan hasil olahan prosesor.</td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
@endsection
