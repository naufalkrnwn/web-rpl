<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriPhotoDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_selected_gallery_photos(): void
    {
        Storage::fake('public');

        $galeri = $this->createGallery('Galeri A');
        $toDelete = $galeri->detailGaleri()->create(['foto' => 'galeri/hapus.jpg']);
        $toKeep = $galeri->detailGaleri()->create(['foto' => 'galeri/simpan.jpg']);
        Storage::disk('public')->put($toDelete->foto, 'foto');
        Storage::disk('public')->put($toKeep->foto, 'foto');

        $this->actingAs(User::factory()->create())
            ->get(route('admin.galeri.edit', $galeri->id))
            ->assertOk()
            ->assertSee('Hapus foto ini');

        $this->patch(route('admin.galeri.update', $galeri->id), [
            'judul' => $galeri->judul,
            'deskripsi' => $galeri->deskripsi,
            'hapus_foto' => [$toDelete->id],
        ])->assertRedirect(route('admin.galeri.index'));

        $this->assertDatabaseMissing('detail_galeri', ['id' => $toDelete->id]);
        $this->assertDatabaseHas('detail_galeri', ['id' => $toKeep->id]);
        Storage::disk('public')->assertMissing($toDelete->foto);
        Storage::disk('public')->assertExists($toKeep->foto);
    }

    public function test_admin_cannot_delete_a_photo_from_another_gallery(): void
    {
        $galeri = $this->createGallery('Galeri A');
        $galeriLain = $this->createGallery('Galeri B');
        $fotoLain = $galeriLain->detailGaleri()->create(['foto' => 'galeri/foto-lain.jpg']);

        $this->from(route('admin.galeri.edit', $galeri->id))
            ->patch(route('admin.galeri.update', $galeri->id), [
                'judul' => $galeri->judul,
                'hapus_foto' => [$fotoLain->id],
            ])
            ->assertRedirect(route('admin.galeri.edit', $galeri->id))
            ->assertSessionHasErrors('hapus_foto.0');

        $this->assertDatabaseHas('detail_galeri', ['id' => $fotoLain->id]);
    }

    private function createGallery(string $judul): Galeri
    {
        return Galeri::create([
            'judul' => $judul,
            'slug' => str_replace(' ', '-', strtolower($judul)),
            'deskripsi' => 'Deskripsi galeri',
        ]);
    }
}
