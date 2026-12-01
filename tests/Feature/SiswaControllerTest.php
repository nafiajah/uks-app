<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_displays_the_student_list_and_create_form(): void
    {
        Siswa::create([
            'nama' => 'Andi Pratama',
            'kelas' => 'X PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'laki-laki',
            'no_hp' => '081234567801',
        ]);

        $this->actingAs(new User(['role' => 'admin']))
            ->get(route('siswa.index'))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertSee('Tambah Siswa');

        $this->actingAs(new User(['role' => 'admin']))
            ->get(route('siswa.create'))
            ->assertOk()
            ->assertSee('name="jurusan"', false)
            ->assertSee('name="no_hp"', false)
            ->assertSee('name="jenis_kelamin"', false);
    }

    public function test_it_can_create_update_and_delete_a_student(): void
    {
        $this->actingAs(new User(['role' => 'admin']))
            ->post(route('siswa.store'), [
                'nama' => 'Siti Rahma',
                'kelas' => 'X PPLG 1',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'perempuan',
                'no_hp' => '081234567802',
            ])->assertRedirect(route('siswa.index'));

        $siswa = Siswa::where('nama', 'Siti Rahma')->firstOrFail();

        $this->actingAs(new User(['role' => 'admin']))
            ->get(route('siswa.edit', $siswa))
            ->assertOk()
            ->assertSee('Siti Rahma');

        $this->actingAs(new User(['role' => 'admin']))
            ->put(route('siswa.update', $siswa), [
                'nama' => 'Siti Rahma Updated',
                'kelas' => 'XI PPLG 2',
                'jurusan' => 'PPLG',
                'jenis_kelamin' => 'perempuan',
                'no_hp' => '081234567802',
            ])->assertRedirect(route('siswa.index'));

        $this->assertDatabaseHas('siswas', [
            'id' => $siswa->id,
            'nama' => 'Siti Rahma Updated',
            'kelas' => 'XI PPLG 2',
        ]);

        $this->actingAs(new User(['role' => 'admin']))
            ->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'));

        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }
}
