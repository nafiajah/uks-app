<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }

    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'nomor_hp',
    ];
}
