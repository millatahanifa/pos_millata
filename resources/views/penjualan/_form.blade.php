@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row g-4">
    {{-- Kolom Daftar Produk --}}
    <div class="col-lg-6">
        <div class="custom-card p-3 p-md-4" style="height: 78vh; display: flex; flex-direction: column; background: #fffaf5; border: 1px solid #f1e5d7; border-radius: 14px; box-shadow: 0 6px 18px rgba(58, 26, 5, 0.04);">
            <h5 class="fw-bold mb-3" style="color: var(--primary-dark, #3a1a05);">Daftar Produk</h5>
            
            {{-- Form Pencarian Diarahkan ke Route penjalan.pos dan membawa ID $sale->id --}}
            <div class="mb-3">
                <form method="GET" action="{{ route('penjualan.pos', $sale->id) }}">
                    <div class="input-group">
                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control rounded-3 ps-3 py-2 shadow-none"
                            placeholder="Cari produk"
                            style="border-color: #f1e5d7; background-color: #ffffff; font-size: 0.9rem; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                        <button type="submit" class="btn px-3" style="background: #faf5ee; color: #78350f; border: 1px solid #f1e5d7; border-top-right-radius: 8px; border-bottom-right-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <div class="pe-1" style="overflow-y: auto; flex-grow: 1;">
                @foreach($products as $product)
                <form method="POST" action="{{ route('itempenjualan.store') }}" class="p-2.5 mb-2 rounded-3 bg-white d-flex align-items-center justify-content-between gap-2" style="border: 1px solid #f1e5d7; box-shadow: 0 3px 10px rgba(58, 26, 5, 0.03);">
                    @csrf
                    <input type="hidden" name="penjualan_id" value="{{ $sale->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="d-flex align-items-center gap-2 overflow-hidden" style="flex: 1;">
                        <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #f7efe7; border: 1px solid #f1e5d7; flex-shrink: 0;">
                            @if(!empty($product->foto))
                                <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <span class="text-muted" style="font-size: 0.6rem;">Foto</span>
                            @endif
                        </div>
                        <div class="text-truncate">
                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.875rem;">{{ $product->nama }}</div>
                            <small class="text-muted text-truncate d-block" style="font-size: 0.75rem;">
                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }} | Stok: {{ $product->stok }}
                            </small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stok }}"
                            class="form-control form-control-sm text-center shadow-none {{ $sale->status === 'COMPLETED' ? 'readonly' : '' }}"
                            style="width: 55px; border-radius: 8px; border-color: #f1e5d7; font-size: 0.85rem;">

                        <button type="submit" class="btn btn-sm text-white {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}" 
                            style="background: #3a1a05; border-radius: 8px; font-weight: 600; font-size: 0.8rem; padding: 0.35rem 0.65rem;">
                            Tambah
                        </button>
                    </div>
                </form>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kolom Keranjang Belanja & Checkout --}}
    <div class="col-lg-6">
        <div class="custom-card p-3 p-md-4" style="height: 78vh; display: flex; flex-direction: column; background: #fffaf5; border: 1px solid #f1e5d7; border-radius: 14px; box-shadow: 0 6px 18px rgba(58, 26, 5, 0.04);">
            <h5 class="fw-bold mb-3" style="color: var(--primary-dark, #3a1a05);">Keranjang Belanja</h5>

            <div class="table-responsive flex-grow-1 mb-3 rounded-3" style="overflow-y: auto; border: 1px solid #f9efe3;">
                <table class="table align-middle table-hover mb-0" style="font-size: 0.875rem;">
                    <thead style="background-color: #faf5ee; position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th class="py-2.5 px-3 text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 800; letter-spacing: 0.5px;">Produk</th>
                            <th class="py-2.5 px-3 text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 800; letter-spacing: 0.5px; white-space: nowrap;">Harga</th>
                            <th class="py-2.5 px-2 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 800; width: 65px;">Jml</th>
                            <th class="py-2.5 px-3 text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 800; letter-spacing: 0.5px; white-space: nowrap;">Subtotal</th>
                            <th class="py-2.5 px-3 text-center text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 800;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sale->itemPenjualan as $item)
                        <tr>
                            <td class="fw-semibold px-3 py-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-3 overflow-hidden d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; background: #f7efe7; border: 1px solid #f1e5d7; flex-shrink: 0;">
                                        @if(!empty($item->produk->foto))
                                            <img src="{{ asset('storage/' . $item->produk->foto) }}" alt="{{ $item->produk->nama ?? '-' }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <span class="text-muted" style="font-size: 0.55rem;">Foto</span>
                                        @endif
                                    </div>
                                    <span class="text-truncate text-dark" style="max-width: 110px; font-weight: 600;" title="{{ $item->produk->nama ?? '-' }}">{{ $item->produk->nama ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-2 text-muted" style="white-space: nowrap; font-size: 0.825rem;">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="px-2 py-2 text-center">
                                <form method="POST" action="{{ route('itempenjualan.update', $item->id) }}">
                                    @csrf @method('PUT')
                                    <input type="number" name="quantity"
                                        value="{{ $item->kuantitas }}"
                                        min="1"
                                        class="form-control form-control-sm text-center mx-auto shadow-none"
                                        style="width: 50px; border-radius: 8px; border-color: #f1e5d7; font-size: 0.8rem; background-color: #fdfbf7;"
                                        onchange="this.form.submit()">
                                </form>
                            </td>
                            <td class="px-3 py-2 fw-bold text-dark" style="white-space: nowrap; font-size: 0.85rem;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-center">
                                <form method="POST" action="{{ route('itempenjualan.destroy', $item->id) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-light text-danger btn-sm p-1 d-inline-flex align-items-center justify-content-center shadow-none" style="border-radius: 8px; width: 28px; height: 28px; border: 1px solid #fee2e2; background-color: #fff5f5;" title="Hapus Item">
                                        <i class="bi bi-trash3" style="font-size: 0.8rem;"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center justify-content-center gap-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-1" style="width: 48px; height: 48px; background: #faf5ee; color: #b45309;">
                                        <i class="bi bi-basket2 fs-5"></i>
                                    </div>
                                    <span style="font-size: 0.875rem; font-weight: 600; color: #78350f;">Keranjang masih kosong</span>
                                    <span style="font-size: 0.75rem;" class="text-muted">Silakan pilih produk di sebelah kiri untuk mulai transaksi.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-3 border-top mt-auto" style="border-color: #f1e5d7 !important;">
                @php
                    $totalBelanja = $sale->itemPenjualan->sum('subtotal');
                @endphp

                <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                    <span class="fw-bold text-muted" style="font-size: 0.875rem;">Total Pembayaran:</span>
                    <span class="fs-4 fw-bold" style="color: #78350f; letter-spacing: -0.5px;">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</span>
                </div>

                <form id="checkout-form-{{ $sale->id }}" method="POST" action="{{ route('penjualan.update', $sale->id) }}">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="rawTotalPembayaran" value="{{ $totalBelanja }}">

                    <!-- Metode Pembayaran Model Tombol -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Metode Pembayaran</label>
                        <input type="hidden" name="payment_method" id="paymentMethodInput" value="{{ old('payment_method', '') }}" required>
                        
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" class="btn w-100 py-2 payment-btn d-flex align-items-center justify-content-center gap-2 shadow-none" data-value="CASH" style="border-radius: 10px; font-size: 0.875rem; font-weight: 600; border: 1px solid #f1e5d7; background-color: #ffffff; color: #3a1a05;">
                                    <i class="bi bi-cash-coin fs-6 text-success"></i> Tunai (Cash)
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="btn w-100 py-2 payment-btn d-flex align-items-center justify-content-center gap-2 shadow-none" data-value="QRIS" style="border-radius: 10px; font-size: 0.875rem; font-weight: 600; border: 1px solid #f1e5d7; background-color: #ffffff; color: #3a1a05;">
                                    <i class="bi bi-qr-code-scan fs-6 text-primary"></i> QRIS
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Input Khusus Pembayaran CASH -->
                    <div id="cashFields" style="display: none;" class="p-3 mb-3 rounded-3 bg-white border" style="border-color: #f1e5d7 !important;">
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary mb-1" style="font-size: 0.75rem;">Uang Dibayar (Rp)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted border-end-0 shadow-none" style="border-color: #f1e5d7; border-radius: 8px 0 0 8px;">Rp</span>
                                <input type="number" name="uang_bayar" id="uangBayar" class="form-control shadow-none border-start-0 ps-1" placeholder="0" value="{{ $sale->uang_bayar }}" style="border-color: #f1e5d7; border-radius: 0 8px 8px 0; font-weight: 600;">
                            </div>
                        </div>
                        <div>
                            <label class="form-label small fw-bold text-secondary mb-1" style="font-size: 0.75rem;">Kembalian</label>
                            <input type="text" id="uangKembalianDisplay" class="form-control form-control-sm bg-light fw-bold text-success shadow-none" readonly value="Rp 0" style="border-radius: 8px; border-color: #f1e5d7;">
                        </div>
                    </div>

                    <button type="submit" class="btn text-white w-100 py-2.5 shadow-sm d-flex align-items-center justify-content-center gap-2 {{ $sale->status == 'COMPLETED' ? 'disabled' : '' }}" 
                        style="background: #059669; border-radius: 10px; font-weight: 700; font-size: 0.9rem; border: none; transition: all 0.2s;">
                        <i class="bi bi-check-circle-fill"></i> Selesaikan Transaksi (Checkout)
                    </button>
                </form>

                <form id="cancel-sale-form-{{ $sale->id }}" action="{{ route('penjualan.destroy', $sale->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('DELETE')

                    <button type="button" onclick="confirmCancelSale({{ $sale->id }})" class="btn w-100 py-2 {{ $sale->status == 'COMPLETED' ? 'disabled' : '' }}" 
                        style="border-radius: 10px; font-weight: 600; font-size: 0.85rem; background-color: #fff5f5; color: #dc2626; border: 1px solid #fee2e2;">
                        <i class="bi bi-x-circle me-1"></i> Batalkan Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>