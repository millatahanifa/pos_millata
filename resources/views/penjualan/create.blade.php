@extends('layouts.app')

@section('title', 'Buat Transaksi Baru - Bubu Bakery')

@section('content')
<div class="top-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
    <div>
        <h1 class="page-title fw-bold mb-1" style="color: var(--primary-dark, #3a1a05); font-size: 1.65rem;">Tambah Penjualan</h1>
        <div class="date-subtitle text-muted fs-6">
            <i class="bi bi-plus-circle me-1"></i> Buat transaksi penjualan baru
        </div>
    </div>
    <div>
        <a href="{{ route('penjualan.index') }}" class="btn d-flex align-items-center gap-2" style="background: #faf5ee; color: #78350f; border: 1px solid #f1e5d7; font-weight: 700; border-radius: 10px; padding: 0.5rem 1rem;">
            Kembali
        </a>
    </div>
</div>

@include('penjualan._form')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentBtns = document.querySelectorAll('.payment-btn');
        const paymentMethodInput = document.getElementById('paymentMethodInput');
        const cashFields = document.getElementById('cashFields');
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
                uangBayarInput.required = true;
            } else {
                cashFields.style.display = 'none';
                uangBayarInput.required = false;
                if (!paymentMethodInput.value) {
                    uangBayarInput.value = '';
                    uangKembalianDisplay.value = 'Rp 0';
                }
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

        if(uangBayarInput) {
            uangBayarInput.addEventListener('input', hitungKembalian);
        }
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