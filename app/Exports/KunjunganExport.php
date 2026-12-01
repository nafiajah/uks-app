<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KunjunganExport implements FromCollection, WithHeadings
{
    public function __construct(private Collection $kunjungans) {}

    public function collection(): Collection
    {
        return $this->kunjungans->map(function (Kunjungan $kunjungan) {
            return [
                $kunjungan->tanggal_kunjungan,
                $kunjungan->siswa?->nama ?? '-',
                $kunjungan->siswa?->kelas ?? '-',
                $kunjungan->keluhan,
                $kunjungan->obat?->nama_obat ?? '-',
                $kunjungan->jumlah_obat,
            ];
        });
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama Siswa', 'Kelas', 'Keluhan', 'Obat', 'Jumlah Obat'];
    }
}
