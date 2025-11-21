<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Display laporan transaksi barang
     */
    public function index(Request $request)
    {
        $query = TransaksiBarang::with('barang');

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        // Filter berdasarkan jenis transaksi
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter berdasarkan barang
        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->barang_id);
        }

        $transaksi = $query->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc')->get();

        // Get all barang for filter dropdown
        $barang = Barang::orderBy('nama')->get();

        // Statistik
        $totalMasuk = TransaksiBarang::where('jenis', 'masuk')
            ->when($request->filled('tanggal_dari'), function($q) use ($request) {
                return $q->whereDate('tanggal', '>=', $request->tanggal_dari);
            })
            ->when($request->filled('tanggal_sampai'), function($q) use ($request) {
                return $q->whereDate('tanggal', '<=', $request->tanggal_sampai);
            })
            ->sum('jumlah');

        $totalKeluar = TransaksiBarang::where('jenis', 'keluar')
            ->when($request->filled('tanggal_dari'), function($q) use ($request) {
                return $q->whereDate('tanggal', '>=', $request->tanggal_dari);
            })
            ->when($request->filled('tanggal_sampai'), function($q) use ($request) {
                return $q->whereDate('tanggal', '<=', $request->tanggal_sampai);
            })
            ->sum('jumlah');

        $totalStok = Barang::sum('stok');

        return view('laporan.index', compact('transaksi', 'barang', 'totalMasuk', 'totalKeluar', 'totalStok'));
    }

    /**
     * Export laporan to Excel/CSV (optional)
     */
    public function export(Request $request)
    {
        // Implementasi export jika diperlukan
        // Bisa menggunakan package seperti Laravel Excel
    }
}
