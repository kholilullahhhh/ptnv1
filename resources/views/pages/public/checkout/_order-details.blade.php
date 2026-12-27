@php
  $statusIcon = match (true) {
      $order->payment_status === 'paid' => 'ri-checkbox-circle-line',
      $order->is_awaiting_payment => 'ri-time-line',
      $order->payment_status === 'refunded' => 'ri-refund-2-line',
      default => 'ri-close-circle-line',
  };
  $statusClass = match (true) {
      $order->payment_status === 'paid' => 'is-success',
      $order->is_awaiting_payment => 'is-pending',
      default => 'is-failed',
  };
@endphp

<div class="lp-order-status-banner {{ $statusClass }}">
  <i class="{{ $statusIcon }}" aria-hidden="true"></i>
  <div>
    <strong>{{ $order->payment_status_label }}</strong>
    <span>
      @if ($order->payment_status === 'paid')
        Pembayaran pesanan <strong>{{ $order->code }}</strong> sudah diterima. Terima kasih.
      @elseif ($order->is_awaiting_payment)
        Pesanan <strong>{{ $order->code }}</strong> menunggu pembayaran{{ $order->expires_at ? ' sebelum ' . $order->expires_at->format('d M Y H:i') : '' }}.
      @elseif ($order->payment_status === 'refunded')
        Pembayaran pesanan <strong>{{ $order->code }}</strong> telah dikembalikan.
      @else
        Pesanan <strong>{{ $order->code }}</strong> {{ strtolower($order->status_label) }}. Stok produk telah dikembalikan.
      @endif
    </span>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="lp-order-card">
      <h2 class="lp-order-card-title">Item Pesanan</h2>
      <div class="table-responsive">
        <table class="table lp-cart-table align-middle">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Harga</th>
              <th>Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($order->items as $item)
              <tr>
                <td>
                  <div class="lp-cart-product">
                    @if ($item->image)
                      @php
                        $imageUrl = is_file(public_path($item->image)) ? asset($item->image) : \Illuminate\Support\Facades\Storage::url($item->image);
                      @endphp
                      <img src="{{ $imageUrl }}" alt="{{ $item->product_name }}" loading="lazy">
                    @endif
                    <div>
                      <span class="lp-cart-product-name">{{ $item->product_name }}</span>
                      <small>{{ $item->product_sku ?: 'Tanpa SKU' }}</small>
                    </div>
                  </div>
                </td>
                <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }} {{ $item->unit }}</td>
                <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="lp-order-totals">
        <div><span>Subtotal</span><strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong></div>
        <div><span>Ongkos Kirim</span><strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong></div>
        <div class="is-total"><span>Total</span><strong>{{ $order->formatted_total }}</strong></div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="lp-order-card">
      <h2 class="lp-order-card-title">Status Pesanan</h2>
      <div class="lp-order-badges">
        <span class="lp-status-pill is-order">{{ $order->status_label }}</span>
        <span class="lp-status-pill is-payment">{{ $order->payment_status_label }}</span>
      </div>
      <dl class="lp-order-meta">
        <div><dt>Kode Pesanan</dt><dd>{{ $order->code }}</dd></div>
        <div><dt>Metode Pembayaran</dt><dd>{{ $order->payment_method ?: '-' }}</dd></div>
        <div><dt>Dibuat</dt><dd>{{ $order->created_at?->format('d M Y H:i') }}</dd></div>
        @if ($order->paid_at)
          <div><dt>Dibayar</dt><dd>{{ $order->paid_at->format('d M Y H:i') }}</dd></div>
        @endif
        @if ($order->is_awaiting_payment && $order->expires_at)
          <div><dt>Batas Pembayaran</dt><dd>{{ $order->expires_at->format('d M Y H:i') }}</dd></div>
        @endif
      </dl>

      @if ($order->is_awaiting_payment)
        @if ($order->snap_redirect_url)
          <a href="{{ $order->snap_redirect_url }}" class="lp-btn lp-btn-primary w-100 mt-3">
            Lanjutkan Pembayaran <i class="ri-arrow-right-line" aria-hidden="true"></i>
          </a>
        @elseif ($order->payment_method === 'simulation')
          <a href="{{ route('public.checkout.simulate', ['order' => $order->code, 'token' => $order->access_token]) }}" class="lp-btn lp-btn-primary w-100 mt-3">
            Buka Halaman Simulasi Pembayaran
          </a>
        @endif
      @endif
    </div>

    <div class="lp-order-card mt-4">
      <h2 class="lp-order-card-title">Data Pengiriman</h2>
      <dl class="lp-order-meta">
        <div><dt>Nama</dt><dd>{{ $order->customer_name }}</dd></div>
        <div><dt>Email</dt><dd>{{ $order->customer_email }}</dd></div>
        <div><dt>Telepon</dt><dd>{{ $order->customer_phone }}</dd></div>
        <div><dt>Alamat</dt><dd>{{ $order->shipping_address }}</dd></div>
        @if ($order->city || $order->province)
          <div><dt>Kota / Provinsi</dt><dd>{{ trim(($order->city ?: '-') . ' / ' . ($order->province ?: '-')) }}</dd></div>
        @endif
        @if ($order->postal_code)
          <div><dt>Kode Pos</dt><dd>{{ $order->postal_code }}</dd></div>
        @endif
        @if ($order->notes)
          <div><dt>Catatan</dt><dd>{{ $order->notes }}</dd></div>
        @endif
      </dl>
    </div>
  </div>
</div>
