<?php

namespace Tests\Feature;

use App\Models\Galeri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_narasumber_and_tanggal_are_saved_when_creating_and_updating_gallery(): void
    {
        Storage::fake('public');

        $this->post(route('admin.galeri.store'), [
            'judul' => 'Workshop',
            'deskripsi' => 'Deskripsi workshop',
            'narasumber' => 'Piero',
            'tanggal' => '2024-06-24',
            'foto' => [$this->pngUpload('poster.png')],
        ])->assertRedirect(route('admin.galeri.index'));

        $galeri = Galeri::firstOrFail();
        $this->assertDatabaseHas('galeri', [
            'id' => $galeri->id,
            'narasumber' => 'Piero',
        ]);
        $this->assertSame('2024-06-24', $galeri->tanggal->format('Y-m-d'));

        $this->patch(route('admin.galeri.update', $galeri->id), [
            'judul' => 'Workshop Diperbarui',
            'deskripsi' => 'Deskripsi terbaru',
            'narasumber' => 'Siti',
            'tanggal' => '2024-06-25',
        ])->assertRedirect(route('admin.galeri.index'));

        $this->assertDatabaseHas('galeri', [
            'id' => $galeri->id,
            'narasumber' => 'Siti',
        ]);
        $this->assertSame('2024-06-25', $galeri->fresh()->tanggal->format('Y-m-d'));
    }

    private function pngUpload(string $name): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/pWQAAAAASUVORK5CYII=', true);

        return UploadedFile::fake()->createWithContent($name, $content);
    }
}
