<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    // ✅ tambahkan ini
    protected $table = 'suppliers'; // sesuai migration kamu

    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'lead_time',
    ];

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_supplier', 'id');
    }
}
