<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }

    protected $fillable = [
        'siswa_id',
        'obat_id',
        'keluhan',
        'jumlah_obat',
        'tanggal_kunjungan',
    ];
}
