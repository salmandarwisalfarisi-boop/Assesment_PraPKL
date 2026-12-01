<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }
}
