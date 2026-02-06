<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Barang;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with(['barang', 'pelanggan'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        
        return view('user.penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $barangs = Barang::where('user_id', Auth::id())->get();
        $pelanggans = Pelanggan::where('user_id', Auth::id())->get();
        
        return view('user.penjualan.create', compact('barangs', 'pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|exists:barangs,kode_barang',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'jumlah_jual' => 'required|integer|min:1'
        ]);

        // Cek stok cukup
        $barang = Barang::where('kode_barang', $request->kode_barang)->first();
        if ($barang->stok_barang < $request->jumlah_jual) {
            return back()->withErrors(['jumlah_jual' => 'Stok barang tidak mencukupi! Stok tersedia: ' . $barang->stok_barang]);
        }

        Penjualan::create([
            'user_id' => Auth::id(),
            'kode_barang' => $request->kode_barang,
            'pelanggan_id' => $request->pelanggan_id,
            'jumlah_jual' => $request->jumlah_jual
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan!');
    }

    public function edit(Penjualan $penjualan)
    {
        // Authorization
        if ($penjualan->user_id != Auth::id()) {
            abort(403);
        }

        $barangs = Barang::where('user_id', Auth::id())->get();
        $pelanggans = Pelanggan::where('user_id', Auth::id())->get();
        
        return view('user.penjualan.edit', compact('penjualan', 'barangs', 'pelanggans'));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        // Authorization
        if ($penjualan->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kode_barang' => 'required|exists:barangs,kode_barang',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'jumlah_jual' => 'required|integer|min:1'
        ]);

        // Ambil barang lama dan barang baru
        $oldBarang = Barang::where('kode_barang', $penjualan->kode_barang)->first();
        $newBarang = Barang::where('kode_barang', $request->kode_barang)->first();
        
        // Cek stok cukup
        if ($oldBarang->kode_barang == $newBarang->kode_barang) {
            // Sama barang - hitung selisih
            $selisih = $request->jumlah_jual - $penjualan->jumlah_jual;
            if ($newBarang->stok_barang < $selisih) {
                return back()->withErrors(['jumlah_jual' => 'Stok barang tidak mencukupi! Stok tersedia: ' . $newBarang->stok_barang]);
            }
        } else {
            // Barang berbeda - cek stok barang baru
            if ($newBarang->stok_barang < $request->jumlah_jual) {
                return back()->withErrors(['jumlah_jual' => 'Stok barang tidak mencukupi! Stok tersedia: ' . $newBarang->stok_barang]);
            }
        }

        $penjualan->update([
            'kode_barang' => $request->kode_barang,
            'pelanggan_id' => $request->pelanggan_id,
            'jumlah_jual' => $request->jumlah_jual
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diperbarui!');
    }

    public function destroy(Penjualan $penjualan)
    {
        // Authorization
        if ($penjualan->user_id != Auth::id()) {
            abort(403);
        }

        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
    }

    public function print()
    {
        $penjualans = Penjualan::with(['barang', 'pelanggan'])
            ->where('user_id', Auth::id())
            ->get();
        
        return view('user.penjualan.print', compact('penjualans'));
    }
}