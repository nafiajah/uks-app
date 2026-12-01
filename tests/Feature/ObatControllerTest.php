<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObatControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_displays_the_obat_create_form(): void
    {
        $this->actingAs(new User(['role' => 'admin']))
            ->get(route('obat.create'))
            ->assertOk()
            ->assertSee('name="nama_obat"', false)
            ->assertSee('name="tanggal_kadaluarsa"', false);
    }

    public function test_store_requires_obat_fields(): void
    {
        $this->actingAs(new User(['role' => 'admin']))
            ->post(route('obat.store'), [])
            ->assertSessionHasErrors(['nama_obat', 'kategori', 'jumlah_stok', 'satuan']);
    }

    public function test_store_rejects_negative_stock_and_invalid_expiry_date(): void
    {
        $this->actingAs(new User(['role' => 'admin']))
            ->post(route('obat.store'), [
                'nama_obat' => 'Obat Tes',
                'kategori' => 'Tablet',
                'jumlah_stok' => -1,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => 'bukan-tanggal',
            ])->assertSessionHasErrors(['jumlah_stok', 'tanggal_kadaluarsa']);
    }
}
