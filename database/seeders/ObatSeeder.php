<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            ['nama_obat' => 'Paracetamol 500mg', 'kategori' => 'Obat demam', 'jumlah_stok' => 50, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2027-12-31'],
            ['nama_obat' => 'Antasida', 'kategori' => 'Obat maag', 'jumlah_stok' => 10, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2027-06-30'],
            ['nama_obat' => 'Plester Luka', 'kategori' => 'Perlengkapan P3K', 'jumlah_stok' => 100, 'satuan' => 'pcs', 'tanggal_kadaluarsa' => null],
        ];

        foreach ($medicines as $medicine) {
            Obat::updateOrCreate(['nama_obat' => $medicine['nama_obat']], $medicine);
        }
    }
}
