<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_requires_the_necessary_visit_fields(): void
    {
        $this->actingAs(new User(['role' => 'admin']))
            ->post(route('kunjungan.store'), [])
            ->assertSessionHasErrors([
                'siswa_id',
                'keluhan',
                'jumlah_obat',
                'tanggal_kunjungan',
            ]);
    }

    public function test_storing_a_visit_decreases_medicine_stock(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Andi Pratama',
            'kelas' => 'X PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'laki-laki',
            'no_hp' => '081234567801',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Tablet',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
        ]);

        $this->actingAs(new User(['role' => 'admin']))
            ->post(route('kunjungan.store'), [
                'siswa_id' => $siswa->id,
                'obat_id' => $obat->id,
                'keluhan' => 'Demam',
                'jumlah_obat' => 2,
                'tanggal_kunjungan' => '2026-12-01',
            ])
            ->assertRedirect(route('kunjungan.index'));

        $this->assertDatabaseHas('obats', ['id' => $obat->id, 'jumlah_stok' => 8]);
        $this->assertDatabaseHas('kunjungans', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'keluhan' => 'Demam',
            'jumlah_obat' => 2,
        ]);
    }
}
