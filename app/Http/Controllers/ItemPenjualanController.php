<?php

namespace App\Http\Controllers;

use App\Models\ItemPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ItemPenjualanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'penjualan_id'   => 'required|exists:penjualan,id',
            'product_id'     => 'required|exists:produk,id',
            'quantity'       => 'required|integer|min:1',
            'harga_custom'   => 'nullable|numeric|min:0', // <-- Validasi harga custom fleksibel
            'catatan_custom' => 'nullable|string'        // <-- Validasi catatan custom
        ]);

        $product = Produk::findOrFail($request->product_id);

        if ($product->stok < $request->quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi!');
        }

        // Tentukan harga satuan: pakai harga custom jika diisi kasir, jika tidak pakai harga asli produk
        $hargaSatuan = $request->filled('harga_custom') ? $request->harga_custom : $product->harga_jual;

        DB::transaction(function () use ($request, $product, $hargaSatuan) {
            // Kurangi stok produk
            $product->decrement('stok', $request->quantity);

            // Simpan ke item_penjualan beserta harga satuan, subtotal, dan catatan custom
            $item = ItemPenjualan::create([
                'penjualan_id'   => $request->penjualan_id,
                'produk_id'      => $product->id,
                'kuantitas'      => $request->quantity,
                'harga_satuan'   => $hargaSatuan,
                'subtotal'       => $hargaSatuan * $request->quantity,
                'catatan_custom' => $request->catatan_custom,
            ]);

            // Update total pembayaran di tabel penjualan secara otomatis
            $item->penjualan->update([
                'total_pembayaran' => $item->penjualan->itemPenjualan()->sum('subtotal')
            ]);
        });

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, ItemPenjualan $itempenjualan)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $penjualanId = $itempenjualan->penjualan_id;

        DB::transaction(function () use ($request, $itempenjualan) {
            $produk = $itempenjualan->produk()->lockForUpdate()->first();
            $selisih = $request->quantity - $itempenjualan->kuantitas;

            if ($selisih > 0) {
                if ($produk->stok < $selisih) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi.'
                    ]);
                }
                $produk->decrement('stok', $selisih);
            }

            if ($selisih < 0) {
                $produk->increment('stok', abs($selisih));
            }

            $itempenjualan->update([
                'kuantitas' => $request->quantity,
                'subtotal'  => $request->quantity * $itempenjualan->harga_satuan
            ]);

            $itempenjualan->penjualan->update([
                'total_pembayaran' => $itempenjualan->penjualan->itemPenjualan()->sum('subtotal')
            ]);
        });

        return redirect()->route('penjualan.pos', $penjualanId)
                         ->with('success', 'Item berhasil diperbarui');
    }

    public function destroy(ItemPenjualan $itempenjualan)
    {
        $penjualanId = $itempenjualan->penjualan_id;

        DB::transaction(function () use ($itempenjualan) {
            $produk = $itempenjualan->produk;
            $sale   = $itempenjualan->penjualan;

            if ($produk) {
                $produk->increment('stok', $itempenjualan->kuantitas);
            }

            $itempenjualan->delete();

            $sale->update([
                'total_pembayaran' => $sale->itemPenjualan()->sum('subtotal')
            ]);
        });

        return redirect()->route('penjualan.pos', $penjualanId)
                         ->with('success', 'Item berhasil dihapus');
    }
}