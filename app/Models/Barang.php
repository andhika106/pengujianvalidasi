<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ Tambahkan ini

class Barang extends Model
{
    use HasFactory, SoftDeletes; // ✅ Aktifkan fitur SoftDeletes

    protected $table = 'barang'; // atau nama tabel kamu

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'stok_barang',
        'id_supplier',
        'id_satuan',
        'harga_beli',
        'harga_jual',
        'posisi',
    ];

    // 🔹 Relasi ke Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id');
    }

    // 🔹 Relasi ke Satuan
    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'id_satuan', 'id');
    }
}
