<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
        ]);

        Barang::create([
            'nama' => $request->nama,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama' => $request->nama,
            'stok' => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus!');
    }

    /**
     * Handle barang masuk (increase stock)
     */
    public function barangMasuk(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $barang = Barang::findOrFail($id);
            
            // Update stok barang
            $barang->stok += $request->jumlah;
            $barang->save();

            // Simpan transaksi
            TransaksiBarang::create([
                'barang_id' => $id,
                'jenis' => 'masuk',
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'tanggal' => $request->tanggal,
            ]);

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Barang masuk berhasil dicatat! Stok bertambah ' . $request->jumlah);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('barang.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Handle barang keluar (decrease stock)
     */
    public function barangKeluar(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $barang = Barang::findOrFail($id);
            
            // Validasi stok cukup
            if ($barang->stok < $request->jumlah) {
                return redirect()->route('barang.index')->with('error', 'Stok tidak cukup! Stok tersedia: ' . $barang->stok);
            }

            // Update stok barang
            $barang->stok -= $request->jumlah;
            $barang->save();

            // Simpan transaksi
            TransaksiBarang::create([
                'barang_id' => $id,
                'jenis' => 'keluar',
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'tanggal' => $request->tanggal,
            ]);

            DB::commit();
            return redirect()->route('barang.index')->with('success', 'Barang keluar berhasil dicatat! Stok berkurang ' . $request->jumlah);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('barang.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
