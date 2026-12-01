<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['nama' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'laki-laki', 'nomor_hp' => '081234567801'],
            ['nama' => 'Rizky Pratama', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'laki-laki', 'nomor_hp' => '081234567802'],
            ['nama' => 'Dinda Putri', 'kelas' => 'XI PPLG 2', 'jurusan' => 'PPLG', 'jenis_kelamin' => 'perempuan', 'nomor_hp' => '081234567803'],
        ];

        foreach ($students as $student) {
            Siswa::updateOrCreate(['nama' => $student['nama'], 'kelas' => $student['kelas']], $student);
        }
    }
}
