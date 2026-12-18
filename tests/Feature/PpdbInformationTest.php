<?php

namespace Tests\Feature;

use App\Models\PpdbInformation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PpdbInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_frontend_shows_empty_state_when_no_published_information_exists(): void
    {
        PpdbInformation::create([
            'title' => 'Draft PPDB',
            'academic_year' => '2026/2027',
            'description' => 'Informasi yang belum dipublikasikan.',
            'is_published' => false,
        ]);

        $this->get(route('frontend.ppdb.show'))
            ->assertOk()
            ->assertSee('Informasi PPDB Belum Tersedia')
            ->assertDontSee('Draft PPDB');
    }

    public function test_frontend_shows_latest_published_information_and_optional_links(): void
    {
        PpdbInformation::create([
            'title' => 'PPDB Lama',
            'academic_year' => '2025/2026',
            'description' => 'Data lama.',
            'is_published' => true,
        ]);

        PpdbInformation::create([
            'title' => 'PPDB Terbaru',
            'academic_year' => '2026/2027',
            'description' => 'Pendaftaran calon peserta didik baru.',
            'requirements' => "Ijazah atau surat keterangan lulus\nKartu keluarga",
            'registration_url' => 'https://example.test/daftar',
            'is_published' => true,
        ]);

        $this->get(route('frontend.ppdb.show'))
            ->assertOk()
            ->assertSee('PPDB Terbaru')
            ->assertSee('2026/2027')
            ->assertSee('Pendaftaran calon peserta didik baru.')
            ->assertSee('Ijazah atau surat keterangan lulus')
            ->assertSee('Daftar Sekarang')
            ->assertDontSee('PPDB Lama')
            ->assertDontSee('Lihat Pengumuman');
    }

    public function test_authenticated_admin_can_manage_published_ppdb_with_poster(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.ppdb.create'))
            ->assertOk();

        $this->post(route('admin.ppdb.store'), [
            'title' => 'Penerimaan Peserta Didik Baru',
            'academic_year' => '2026/2027',
            'description' => 'Informasi resmi penerimaan peserta didik.',
            'requirements' => "Ijazah\nKartu keluarga",
            'poster' => UploadedFile::fake()->image('poster.png'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.ppdb.index'));

        $ppdb = PpdbInformation::firstOrFail();
        $this->assertTrue($ppdb->is_published);
        Storage::disk('public')->assertExists($ppdb->poster_path);
        $this->get(route('frontend.ppdb.show'))
            ->assertOk()
            ->assertSee('Penerimaan Peserta Didik Baru');

        $poster = $ppdb->poster_path;
        $this->patch(route('admin.ppdb.update', $ppdb), [
            'title' => 'Informasi PPDB Diperbarui',
            'academic_year' => '2026/2027',
            'description' => 'Informasi yang telah diperbarui.',
            'is_published' => '0',
        ])->assertRedirect(route('admin.ppdb.index'));

        $this->assertFalse($ppdb->fresh()->is_published);
        Storage::disk('public')->assertExists($poster);
        $this->get(route('frontend.ppdb.show'))
            ->assertOk()
            ->assertSee('Informasi PPDB Belum Tersedia')
            ->assertDontSee('Informasi PPDB Diperbarui');

        $this->delete(route('admin.ppdb.destroy', $ppdb))
            ->assertRedirect(route('admin.ppdb.index'));
        $this->assertDatabaseMissing('ppdb_informations', ['id' => $ppdb->id]);
        Storage::disk('public')->assertMissing($poster);
    }

    public function test_ppdb_admin_routes_require_authentication(): void
    {
        $this->get(route('admin.ppdb.index'))
            ->assertRedirect(route('login'));
    }

    public function test_closing_date_can_be_set_without_an_opening_date(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.ppdb.store'), [
                'title' => 'Informasi PPDB',
                'academic_year' => '2026/2027',
                'description' => 'Informasi pendaftaran.',
                'registration_closes_at' => '2027-01-30',
            ])
            ->assertRedirect(route('admin.ppdb.index'));

        $ppdb = PpdbInformation::firstOrFail();
        $this->assertNull($ppdb->registration_opens_at);
        $this->assertSame('2027-01-30', $ppdb->registration_closes_at->format('Y-m-d'));
    }
}
