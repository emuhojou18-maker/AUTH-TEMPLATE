<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_barang',
        'pelanggan_id',
        'jumlah_jual',
        'total_harga'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // Event untuk mengurangi stok barang
    protected static function booted()
    {
        static::creating(function ($penjualan) {
            // Ambil harga barang
            $barang = Barang::where('kode_barang', $penjualan->kode_barang)->first();
            if ($barang) {
                // Hitung total harga
                $penjualan->total_harga = $barang->harga_barang * $penjualan->jumlah_jual;
                
                // Kurangi stok barang
                $barang->stok_barang -= $penjualan->jumlah_jual;
                $barang->save();
            }
        });

        static::updating(function ($penjualan) {
            // Ambil data lama dari database
            $oldPenjualan = Penjualan::find($penjualan->id);
            
            if ($oldPenjualan) {
                // Jika kode barang berubah, kembalikan stok barang lama
                if ($oldPenjualan->kode_barang != $penjualan->kode_barang) {
                    $oldBarang = Barang::where('kode_barang', $oldPenjualan->kode_barang)->first();
                    if ($oldBarang) {
                        $oldBarang->stok_barang += $oldPenjualan->jumlah_jual;
                        $oldBarang->save();
                    }
                }
                
                // Update barang baru (atau barang yang sama)
                $barang = Barang::where('kode_barang', $penjualan->kode_barang)->first();
                if ($barang) {
                    // Jika kode barang sama, sesuaikan stok dengan perbedaan jumlah
                    if ($oldPenjualan->kode_barang == $penjualan->kode_barang) {
                        $selisih = $penjualan->jumlah_jual - $oldPenjualan->jumlah_jual;
                        $barang->stok_barang -= $selisih;
                    } else {
                        // Jika kode barang beda, kurangi stok barang baru
                        $barang->stok_barang -= $penjualan->jumlah_jual;
                    }
                    
                    // Update total harga
                    $penjualan->total_harga = $barang->harga_barang * $penjualan->jumlah_jual;
                    
                    $barang->save();
                }
            }
        });

        static::deleting(function ($penjualan) {
            // Kembalikan stok saat menghapus
            $barang = Barang::where('kode_barang', $penjualan->kode_barang)->first();
            if ($barang) {
                $barang->stok_barang += $penjualan->jumlah_jual;
                $barang->save();
            }
        });
    }
}