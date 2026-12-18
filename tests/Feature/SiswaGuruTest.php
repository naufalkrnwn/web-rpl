<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaGuruTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_select_a_created_guru_when_adding_a_student(): void
    {
        $guru = Guru::create([
            'nip' => '19870002',
            'nama_guru' => 'Budi Santoso',
            'mata_pelajaran' => 'Bahasa Indonesia',
            'pendidikan_terakhir' => 'S1 Pendidikan',
            'email' => 'budi@example.test',
        ]);

        $this->get(route('siswa.create'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Bahasa Indonesia');

        $this->post(route('siswa.store'), [
            'nama' => 'Siti',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '2010-04-15',
            'kelas' => 'X RPL 1',
            'sekolah_asal' => 'SMP Negeri',
            'alamat' => 'Padang',
            'guru_id' => $guru->id,
        ])->assertRedirect(route('siswa.index'));

        $siswa = Siswa::firstOrFail();
        $this->assertSame($guru->id, $siswa->guru_id);
        $this->assertSame('Budi Santoso', $siswa->guru->nama_guru);
    }
}
