<?php

namespace Tests\Feature;

use App\Models\Galeri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendGaleriPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_frontend_galeri_index_renders_gallery_content(): void
    {
        $galeri = Galeri::create([
            'judul' => 'Kegiatan Sekolah',
            'slug' => 'kegiatan-sekolah',
            'deskripsi' => 'Dokumentasi kegiatan sekolah.',
        ]);
        $galeri->detailGaleri()->create(['foto' => 'galeri/kegiatan.jpg']);
        $galeri->detailGaleri()->create(['foto' => 'galeri/kegiatan-2.jpg']);

        $response = $this->get(route('frontend.galeri.index'))
            ->assertOk()
            ->assertSee('Galeri')
            ->assertSee('Kegiatan Sekolah');

        $this->assertSame(1, substr_count($response->getContent(), 'card-title'));
    }

    public function test_frontend_galeri_show_renders_gallery_details(): void
    {
        $galeri = Galeri::create([
            'judul' => 'Kegiatan Sekolah',
            'slug' => 'kegiatan-sekolah',
            'deskripsi' => 'Dokumentasi kegiatan sekolah.',
            'narasumber' => 'Piero',
            'tanggal' => '2024-06-24',
        ]);
        $galeri->detailGaleri()->create(['foto' => 'galeri/kegiatan.jpg']);
        $galeri->detailGaleri()->create(['foto' => 'galeri/kegiatan-2.jpg']);

        $this->get(route('frontend.galeri.show', $galeri->slug))
            ->assertOk()
            ->assertSee('Deskripsi')
            ->assertSee('Dokumentasi kegiatan sekolah.')
            ->assertSee('Narasumber:')
            ->assertSee('Piero')
            ->assertSee('24-06-2024')
            ->assertSee('carousel-control-prev')
            ->assertSee('carousel-control-next');
    }
}
