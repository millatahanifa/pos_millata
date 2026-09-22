<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter bulan dan tahun dari request (default bulan & tahun sekarang)
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Filter transaksi yang statusnya sudah Selesai / COMPLETED
        $query = Penjualan::where('status', 'COMPLETED')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun);

        $totalPendapatan = $query->sum('total_pembayaran');
        $totalTransaksiBerhasil = $query->count();

        // Mengelompokkan data per hari untuk tabel rekap
        $rekapHarian = Penjualan::where('status', 'COMPLETED')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(total_pembayaran) as total_omzet')
            )
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'DESC')
            ->get();

        return view('rekap.index', compact('totalPendapatan', 'totalTransaksiBerhasil', 'rekapHarian', 'bulan', 'tahun'));
    }
}