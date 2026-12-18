<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_be_created_read_updated_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('guru.create'))->assertOk();

        $this->post(route('guru.store'), [
            'nip' => '19870001',
            'nama_guru' => 'Dewi',
            'mata_pelajaran' => 'Matematika',
            'pendidikan_terakhir' => 'S1 Pendidikan',
            'email' => 'dewi@example.test',
        ])->assertRedirect(route('guru.index'));

        $guru = Guru::firstOrFail();
        $this->assertDatabaseHas('gurus', [
            'id' => $guru->id,
            'nip' => '19870001',
            'email' => 'dewi@example.test',
        ]);
        $this->get(route('guru.index'))->assertOk()->assertSee('Dewi');
        $this->get(route('guru.show', $guru->id))->assertOk()->assertSee('Matematika');
        $this->get(route('guru.edit', $guru->id))->assertOk();

        $this->patch(route('guru.update', $guru->id), [
            'nip' => '19870001',
            'nama_guru' => 'Dewi Lestari',
            'mata_pelajaran' => 'Fisika',
            'pendidikan_terakhir' => 'S2 Pendidikan',
            'email' => 'dewi.lestari@example.test',
        ])->assertRedirect(route('guru.index'));

        $this->assertDatabaseHas('gurus', [
            'id' => $guru->id,
            'nama_guru' => 'Dewi Lestari',
            'mata_pelajaran' => 'Fisika',
            'email' => 'dewi.lestari@example.test',
        ]);

        $siswa = Siswa::create([
            'nama' => 'Andi',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '2010-01-01',
            'kelas' => 'X RPL 1',
            'sekolah_asal' => 'SMP Negeri',
            'guru_id' => $guru->id,
        ]);

        $this->delete(route('guru.destroy', $guru->id))
            ->assertRedirect(route('guru.index'));

        $this->assertDatabaseMissing('gurus', ['id' => $guru->id]);
        $this->assertDatabaseHas('siswas', ['id' => $siswa->id, 'guru_id' => null]);
    }
}
