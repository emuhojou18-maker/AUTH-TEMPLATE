<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::where('user_id', Auth::id())->latest()->get();
        return view('user.barang.index', compact('barangs'));
    }

    public function create()
    {
        return view('user.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric|min:0',
            'stok_barang' => 'required|integer|min:0'
        ]);

        Barang::create([
            'user_id' => Auth::id(),
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'harga_barang' => $request->harga_barang,
            'stok_barang' => $request->stok_barang
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(Barang $barang)
    {
        // Authorization
        if ($barang->user_id != Auth::id()) {
            abort(403);
        }
        
        return view('user.barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        // Authorization
        if ($barang->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:255',
            'harga_barang' => 'required|numeric|min:0',
            'stok_barang' => 'required|integer|min:0'
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy(Barang $barang)
    {
        // Authorization
        if ($barang->user_id != Auth::id()) {
            abort(403);
        }

        // Cek apakah barang memiliki penjualan
        if ($barang->penjualans()->count() > 0) {
            return redirect()->route('barang.index')->with('error', 'Tidak dapat menghapus barang yang sudah memiliki penjualan!');
        }

        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }

    public function print()
    {
        $barangs = Barang::where('user_id', Auth::id())->get();
        return view('user.barang.print', compact('barangs'));
    }
}