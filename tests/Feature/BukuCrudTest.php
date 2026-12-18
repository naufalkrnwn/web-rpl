<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BukuCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_buku_can_be_created_updated_and_deleted_with_cover_uploads(): void
    {
        Storage::fake('public');
        $this->get(route('buku.create'))->assertOk();

        $this->post(route('buku.store'), [
            'cover' => $this->pngUpload('cover-lama.png'),
            'judul' => 'Belajar Laravel',
            'tahun_terbit' => 2024,
            'penulis' => 'Ayu',
        ])->assertRedirect(route('buku.index'));

        $buku = Buku::firstOrFail();
        $oldCover = $buku->cover;
        $this->get(route('buku.index'))->assertOk();
        $this->get(route('buku.show', $buku->id))->assertOk();
        $this->get(route('buku.edit', $buku->id))->assertOk();
        Storage::disk('public')->assertExists($oldCover);
        $this->assertDatabaseHas('bukus', [
            'judul' => 'Belajar Laravel',
            'tahun_terbit' => 2024,
            'penulis' => 'Ayu',
        ]);

        $this->patch(route('buku.update', $buku->id), [
            'cover' => $this->pngUpload('cover-baru.png'),
            'judul' => 'Laravel Lanjutan',
            'tahun_terbit' => 2025,
            'penulis' => 'Budi',
        ])->assertRedirect(route('buku.index'));

        $buku->refresh();
        $this->assertSame('Laravel Lanjutan', $buku->judul);
        $this->assertSame(2025, $buku->tahun_terbit);
        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('public')->assertExists($buku->cover);

        $this->delete(route('buku.destroy', $buku->id))
            ->assertRedirect(route('buku.index'));

        $this->assertDatabaseMissing('bukus', ['id' => $buku->id]);
        Storage::disk('public')->assertMissing($buku->cover);
    }

    public function test_buku_cover_must_be_an_image(): void
    {
        Storage::fake('public');

        $this->from(route('buku.create'))
            ->post(route('buku.store'), [
                'cover' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                'judul' => 'Belajar Laravel',
                'tahun_terbit' => 2024,
                'penulis' => 'Ayu',
            ])
            ->assertRedirect(route('buku.create'))
            ->assertSessionHasErrors('cover');

        $this->assertDatabaseCount('bukus', 0);
    }

    private function pngUpload(string $name): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/pWQAAAAASUVORK5CYII=', true);

        return UploadedFile::fake()->createWithContent($name, $content);
    }
}
