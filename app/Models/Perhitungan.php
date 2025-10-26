<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Barang;

class Perhitungan extends Model
{
    protected $table = 'perhitungan_views'; // nama view/tabel kamu

    protected $fillable = [
        'id_barang',
        'tahun_transaksi',
        'kebutuhan_setahun',
        'total_transaksi',
        'penjualan_maksimal',
    ];

    // 🔹 Relasi ke tabel barang
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    // 🔹 Perhitungan SS (Safety Stock)
    protected function ss(): Attribute
    {
        return Attribute::make(
            get: function () {
                $barang = $this->barang;

                if (!$barang || !$barang->supplier) {
                    return 0;
                }

                $kebutuhanSetahun = $this->kebutuhan_setahun ?? 0;
                $totalTransaksi   = $this->total_transaksi ?? 1;
                $penjualanMax     = $this->penjualan_maksimal ?? 0;
                $leadTime         = $barang->supplier->lead_time ?? 0;

                $hasil = round(($penjualanMax - ($kebutuhanSetahun / $totalTransaksi)) * $leadTime);
                return max($hasil, 0);
            }
        );
    }
}
