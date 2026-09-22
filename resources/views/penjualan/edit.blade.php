@extends('layouts.app')

@section('title', 'Edit Penjualan - Bubu Bakery')

@section('content')
<div class="top-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
    <div>
        <h1 class="page-title fw-bold mb-1" style="color: var(--primary-dark, #3a1a05); font-size: 1.65rem;">Edit Penjualan</h1>
        <div class="date-subtitle text-muted fs-6">
            <i class="bi bi-pencil-square me-1"></i> Perbarui transaksi penjualan dan keranjang belanja
        </div>
    </div>
    <div>
        <a href="{{ route('penjualan.index') }}" class="btn d-flex align-items-center gap-2" style="background: #faf5ee; color: #78350f; border: 1px solid #f1e5d7; font-weight: 700; border-radius: 10px; padding: 0.5rem 1rem;">
            Kembali
        </a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row g-4">
    <!-- KOLOM KIRI: DAFTAR PRODUK -->
    <div class="col-lg-6">
        <div class="custom-card p-3 p-md-4" style="height: 78vh; display: flex; flex-direction: column; background: #fffaf5; border: 1px solid #f1e5d7; border-radius: 14px; box-shadow: 0 6px 18px rgba(58, 26, 5, 0.04);">
            <h5 class="fw-bold mb-3" style="color: var(--primary-dark, #3a1a05);">Daftar Produk</h5>
            
            <div class="mb-3">
                <form method="GET" action="">
                    <div class="input-group">
                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control rounded-3 ps-3 py-2 shadow-none"
                            placeholder="Cari produk..."
                            style="border-color: #f1e5d7; background-color: #ffffff; font-size: 0.9rem;"
                            onkeyup="this.form.submit()">
                    </div>
                </form>
            </div>

            <div class="pe-1" style="overflow-y: auto; flex-grow: 1;">
                @foreach($products as $product)
                <form method="POST" action="{{ route('itempenjualan.store') }}" class="p-3 mb-2 rounded-3 bg-white" style="border: 1px solid #f1e5d7; box-shadow: 0 3px 10px rgba(58, 26, 5, 0.03);">
                    @csrf
                    <input type="hidden" name="penjualan_id" value="{{ $sale->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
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
                            {{-- Atribut max dihapus agar tidak muncul pop-up error bawaan browser --}}
                            <input type="number" name="quantity" value="1" min="1"
                                class="form-control form-control-sm text-center shadow-none {{ $sale->status === 'COMPLETED' ? 'readonly' : '' }}"
                                style="width: 55px; border-radius: 8px; border-color: #f1e5d7; font-size: 0.85rem;">

                            <button type="submit" class="btn btn-sm text-white {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}" 
                                style="background: #3a1a05; border-radius: 8px; font-weight: 600; font-size: 0.8rem; padding: 0.35rem 0.65rem;">
                                Tambah
                            </button>
                        </div>
                    </div>

                    <!-- INPUT CUSTOM HARGA & CATATAN KUSTOM -->
                    <div class="row g-2 mt-1 pt-2 border-top" style="border-color: #f9efe3 !important;">
                        <div class="col-5">
                            <input type="number" name="harga_custom" 
                                class="form-control form-control-sm shadow-none" 
                                placeholder="Harga (Opsional)" 
                                style="font-size: 0.75rem; border-color: #f1e5d7; border-radius: 8px; background-color: #fdfbf7;">
                        </div>
                        <div class="col-7">
                            <input type="text" name="catatan_custom" 
                                class="form-control form-control-sm shadow-none" 
                                placeholder="Catatan custom (warna, tulisan, dll)" 
                                style="font-size: 0.75rem; border-color: #f1e5d7; border-radius: 8px; background-color: #fdfbf7;">
                        </div>
                    </div>
                </form>
                @endforeach
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: KERANJANG BELANJA -->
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
                                    <div>
                                        <span class="text-truncate text-dark d-block" style="max-width: 110px; font-weight: 600;" title="{{ $item->produk->nama ?? '-' }}">{{ $item->produk->nama ?? '-' }}</span>
                                        @if(!empty($item->catatan_custom))
                                            <small class="text-muted d-block" style="font-size: 0.7rem; font-style: italic;">Catatan: {{ $item->catatan_custom }}</small>
                                        @endif
                                    </div>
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
                <div class="d-flex justify-content-between align-items-center mb-3 px-1">
                    <span class="fw-bold text-muted" style="font-size: 0.875rem;">Total Pembayaran:</span>
                    <span class="fs-4 fw-bold" style="color: #78350f; letter-spacing: -0.5px;">Rp {{ number_format($sale->total_pembayaran, 0, ',', '.') }}</span>
                </div>

                <form id="checkout-form-{{ $sale->id }}" method="POST" action="{{ route('penjualan.update', $sale->id) }}">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="rawTotalPembayaran" value="{{ $sale->total_pembayaran }}">

                    <!-- Metode Pembayaran -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary mb-1.5" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Metode Pembayaran</label>
                        <input type="hidden" name="payment_method" id="paymentMethodInput" value="{{ old('payment_method', $sale->metode_pembayaran) }}" required>
                        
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

                    <!-- Tampilan Gambar QRIS Asli -->
                    <div id="qrisFields" style="display: none;" class="p-2 mb-2 text-center rounded-3 bg-white border" style="border-color: #f1e5d7 !important;">
                        <div class="fw-bold text-secondary mb-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Scan Barcode QRIS</div>
                        <div class="p-1 bg-light d-inline-block rounded mb-1">
                            <img src="{{ asset('img/barcode.jpeg') }}" alt="QRIS Bubu Bakery" style="width: 130px; height: 130px; object-fit: contain; display: block; margin: 0 auto;">
                        </div>
                        <div class="text-muted" style="font-size: 0.7rem;">Scan pakai DANA, OVO, atau M-Banking</div>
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
@endsection

@push('scripts')
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000,
            customClass: { popup: 'rounded-4' }
        });
    @endif

    document.addEventListener('DOMContentLoaded', function () {
        const paymentBtns = document.querySelectorAll('.payment-btn');
        const paymentMethodInput = document.getElementById('paymentMethodInput');
        const cashFields = document.getElementById('cashFields');
        const qrisFields = document.getElementById('qrisFields');
        const uangBayarInput = document.getElementById('uangBayar');
        const uangKembalianDisplay = document.getElementById('uangKembalianDisplay');
        const rawTotalInput = document.getElementById('rawTotalPembayaran');

        function updatePaymentUI(selectedVal) {
            paymentBtns.forEach(btn => {
                if (btn.getAttribute('data-value') === selectedVal) {
                    btn.style.backgroundColor = '#faf5ee';
                    btn.style.borderColor = '#3a1a05';
                    btn.style.color = '#3a1a05';
                    btn.style.boxShadow = '0 0 0 2px rgba(58, 26, 5, 0.15)';
                } else {
                    btn.style.backgroundColor = '#ffffff';
                    btn.style.borderColor = '#f1e5d7';
                    btn.style.color = '#3a1a05';
                    btn.style.boxShadow = 'none';
                }
            });

            if (selectedVal === 'CASH') {
                cashFields.style.display = 'block';
                qrisFields.style.display = 'none';
                uangBayarInput.required = true;
            } else if (selectedVal === 'QRIS') {
                cashFields.style.display = 'none';
                qrisFields.style.display = 'block';
                uangBayarInput.required = false;
                uangBayarInput.value = '';
                uangKembalianDisplay.value = 'Rp 0';
            } else {
                cashFields.style.display = 'none';
                qrisFields.style.display = 'none';
                uangBayarInput.required = false;
                uangBayarInput.value = '';
                uangKembalianDisplay.value = 'Rp 0';
            }
        }

        paymentBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const val = this.getAttribute('data-value');
                paymentMethodInput.value = val;
                updatePaymentUI(val);
                if(val === 'CASH') {
                    hitungKembalian();
                }
            });
        });

        if (paymentMethodInput.value) {
            updatePaymentUI(paymentMethodInput.value);
        }

        function hitungKembalian() {
            let total = parseFloat(rawTotalInput.value) || 0;
            let bayar = parseFloat(uangBayarInput.value) || 0;
            let kembalian = bayar - total;

            if (bayar === 0 && !uangBayarInput.value) {
                uangKembalianDisplay.value = 'Rp 0';
                uangKembalianDisplay.classList.remove('text-danger', 'text-success');
                return;
            }

            if (kembalian >= 0) {
                uangKembalianDisplay.value = 'Rp ' + kembalian.toLocaleString('id-ID');
                uangKembalianDisplay.classList.remove('text-danger');
                uangKembalianDisplay.classList.add('text-success');
            } else {
                uangKembalianDisplay.value = 'Uang kurang Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
                uangKembalianDisplay.classList.remove('text-success');
                uangKembalianDisplay.classList.add('text-danger');
            }
        }

        if(paymentMethodInput.value === 'CASH' && uangBayarInput.value) {
            hitungKembalian();
        }

        uangBayarInput.addEventListener('input', hitungKembalian);
    });

    function confirmCancelSale(id) {
        Swal.fire({
            title: 'Yakin ingin membatalkan transaksi ini?',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Batal',
            width: '340px',
            padding: '0.85rem 1rem',
            customClass: {
                popup: 'rounded-4 shadow-sm',
                title: 'fs-6 fw-bold mb-2',
                actions: 'mt-2 mb-0',
                confirmButton: 'rounded-pill px-3 py-1 fs-7 m-1',
                cancelButton: 'rounded-pill px-3 py-1 fs-7 m-1'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancel-sale-form-' + id).submit();
            }
        });
    }
</script>
@endpush