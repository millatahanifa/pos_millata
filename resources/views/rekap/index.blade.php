@extends('layouts.app')

@section('title', 'Rekap Bulanan - Bubu Bakery')

@push('styles')
<style>
    /* Mengatur agar tampilan rapi saat dicetak/disimpan ke PDF */
    @media print {
        nav.navbar, .top-header button, form, .bi-funnel-fill {
            display: none !important;
        }
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
            -webkit-print-color-adjust: exact;
        }
        .custom-card {
            border: 1px solid #ccc !important;
            box-shadow: none !important;
            background: #ffffff !important;
        }
    }
</style>
@endpush

@section('content')
<div class="top-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
    <div>
        <h1 class="page-title fw-bold mb-1" style="color: var(--primary-dark, #3a1a05); font-size: 1.65rem;">Rekapitulasi Penjualan</h1>
        <div class="date-subtitle text-muted fs-6">
            <i class="bi bi-file-earmark-text me-1"></i> Analisis omzet bulanan dan tren transaksi harian toko
        </div>
    </div>
    <div>
        {{-- Tombol Simpan ke PDF via Print Browser --}}
        <button onclick="window.print()" class="btn text-white d-flex align-items-center gap-2 shadow-sm" style="background: #3a1a05; border-radius: 10px; font-weight: 600; padding: 0.5rem 1.2rem; font-size: 0.9rem;">
            <i class="bi bi-file-earmark-pdf-fill"></i> Simpan ke PDF
        </button>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="row g-4 mb-4">
    <!-- Filter Laporan -->
    <div class="col-lg-6">
        <div class="custom-card p-4 h-100 bg-white" style="border: 1px solid #f1e5d7; border-radius: 14px; box-shadow: 0 4px 12px rgba(58, 26, 5, 0.03);">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-funnel-fill text-warning"></i>
                <h6 class="fw-bold mb-0" style="color: #3a1a05;">Filter Laporan</h6>
            </div>
            <form method="GET" action="{{ route('admin.penjualan.rekap') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-secondary">BULAN</label>
                    <select name="bulan" class="form-select shadow-none" style="border-color: #f1e5d7; font-size: 0.85rem; border-radius: 8px;">
                        @php
                            $months = [
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', 
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni', 
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September', 
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ];
                        @endphp
                        @foreach($months as $key => $name)
                            <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">TAHUN</label>
                    <select name="tahun" class="form-select shadow-none" style="border-color: #f1e5d7; font-size: 0.85rem; border-radius: 8px;">
                        @for($y = date('Y'); $y >= 2024; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn text-white w-100 shadow-none py-2" style="background: #b45309; border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ringkasan Total Pendapatan & Transaksi -->
    <div class="col-lg-6">
        <div class="row g-3 h-100">
            <div class="col-sm-6">
                <div class="p-4 h-100 bg-white rounded-4 d-flex flex-column justify-content-between position-relative overflow-hidden" style="border: 1px solid #f1e5d7; box-shadow: 0 4px 12px rgba(58, 26, 5, 0.03);">
                    <div>
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Pendapatan</span>
                        <h4 class="fw-bold mt-1 mb-0" style="color: #78350f; font-size: 1.35rem;">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h4>
                    </div>
                    <div class="position-absolute text-warning opacity-25" style="right: 15px; bottom: 10px; font-size: 2.5rem;"><i class="bi bi-wallet2"></i></div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="p-4 h-100 bg-white rounded-4 d-flex flex-column justify-content-between position-relative overflow-hidden" style="border: 1px solid #f1e5d7; box-shadow: 0 4px 12px rgba(58, 26, 5, 0.03);">
                    <div>
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Total Transaksi Berhasil</span>
                        <h4 class="fw-bold mt-1 mb-0 text-success" style="font-size: 1.35rem;">{{ $totalTransaksiBerhasil ?? 0 }} <span class="fs-6 text-muted fw-normal">Transaksi</span></h4>
                    </div>
                    <div class="position-absolute text-success opacity-25" style="right: 15px; bottom: 10px; font-size: 2.5rem;"><i class="bi bi-cart-check-fill"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- KARTU GRAFIK TREN PENDAPATAN HARIAN -->
<div class="custom-card p-4 bg-white mb-4" style="border: 1px solid #f1e5d7; border-radius: 14px; box-shadow: 0 4px 18px rgba(58, 26, 5, 0.04);">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom" style="border-color: #f9efe3 !important;">
        <h5 class="fw-bold mb-0" style="color: #3a1a05; font-size: 1rem;"><i class="bi bi-bar-chart-fill me-1 text-warning"></i> Grafik Tren Pendapatan Harian</h5>
        <span class="badge bg-light text-muted border px-3 py-1.5 rounded-pill" style="font-size: 0.75rem;">Statistik Bulan Berjalan</span>
    </div>
    <div style="position: relative; height: 260px; width: 100%;">
        <canvas id="grafikPendapatan"></canvas>
    </div>
</div>

<!-- Tabel Rincian Pendapatan Harian -->
<div class="custom-card p-4 bg-white" style="border: 1px solid #f1e5d7; border-radius: 14px; box-shadow: 0 4px 18px rgba(58, 26, 5, 0.04);">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom" style="border-color: #f9efe3 !important;">
        <h5 class="fw-bold mb-0" style="color: #3a1a05; font-size: 1rem;"><i class="bi bi-table me-1 text-warning"></i> Rincian Pendapatan Harian</h5>
        <span class="badge bg-light text-muted border px-3 py-2 rounded-pill" style="font-size: 0.75rem;">Bulan Terpilih</span>
    </div>

    <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
        <table class="table align-middle table-hover mb-0" style="font-size: 0.875rem;">
            <thead style="background-color: #faf5ee; position: sticky; top: 0; z-index: 1;">
                <tr>
                    <th class="py-2.5 px-3 text-secondary text-uppercase" style="font-size: 0.7rem; font-weight: 800;">Tanggal</th>
                    <th class="py-2.5 px-3 text-secondary text-uppercase text-center" style="font-size: 0.7rem; font-weight: 800;">Jumlah Transaksi</th>
                    <th class="py-2.5 px-3 text-secondary text-uppercase text-end" style="font-size: 0.7rem; font-weight: 800;">Pendapatan Harian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapHarian ?? [] as $rekap)
                <tr>
                    <td class="px-3 py-2.5 fw-semibold text-dark">{{ date('d F Y', strtotime($rekap->tanggal)) }}</td>
                    <td class="px-3 py-2.5 text-center"><span class="badge bg-light text-dark border px-2 py-1">{{ $rekap->jumlah_transaksi }} Transaksi</span></td>
                    <td class="px-3 py-2.5 fw-bold text-success text-end">Rp {{ number_format($rekap->total_omzet, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-5">
                        <div class="text-muted d-flex flex-column align-items-center justify-content-center gap-1">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-1" style="width: 45px; height: 45px; background: #faf5ee; color: #b45309;"><i class="bi bi-journal-x fs-5"></i></div>
                            <span style="font-size: 0.85rem; font-weight: 600; color: #78350f;">Belum ada data rekap untuk bulan ini</span>
                            <span style="font-size: 0.75rem;" class="text-muted">Transaksi dengan status "SELESAI" (COMPLETED) akan otomatis muncul di sini.</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rawData = @json($rekapHarian ?? []);
        const labels = [];
        const dataOmzet = [];

        const selectedBulan = "{{ $bulan }}";
        const selectedTahun = "{{ $tahun }}";
        const daysInMonth = new Date(selectedTahun, selectedBulan, 0).getDate();

        const dataMap = {};
        rawData.forEach(item => {
            let dayNum = parseInt(item.tanggal.split('-')[2]);
            dataMap[dayNum] = item.total_omzet;
        });

        for (let i = 1; i <= daysInMonth; i++) {
            labels.push(i + ' ' + getMonthName(selectedBulan));
            dataOmzet.push(dataMap[i] || 0);
        }

        function getMonthName(monthNum) {
            const months = {
                '01': 'Jan', '02': 'Feb', '03': 'Mar', '04': 'Apr', 
                '05': 'Mei', '06': 'Jun', '07': 'Jul', '08': 'Agt', 
                '09': 'Sep', '10': 'Okt', '11': 'Nov', '12': 'Des'
            };
            return months[monthNum] || '';
        }

        const ctx = document.getElementById('grafikPendapatan').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan Harian (Rp)',
                    data: dataOmzet,
                    backgroundColor: 'rgba(217, 119, 6, 0.75)',
                    borderColor: 'rgb(180, 83, 9)',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endpush