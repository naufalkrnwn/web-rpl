<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProjectFormPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_and_edit_project_pages_render_the_consistent_form(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.project.create'))
            ->assertOk()
            ->assertSee('Tambah Project')
            ->assertSee(route('admin.project.store'))
            ->assertSee('Pilih Gambar')
            ->assertSee('required');

        $project = Project::create([
            'judul' => 'Aplikasi Sekolah',
            'slug' => 'aplikasi-sekolah-test',
            'gambar' => 'project/sekolah.jpg',
            'deskripsi' => 'Aplikasi untuk kebutuhan sekolah.',
            'kategori' => 'Aplikasi',
            'lokasi' => 'Lubuk Sikaping',
            'tanggal_project' => '2026-10-12',
            'link_project' => 'https://example.test',
        ]);

        $this->get(route('admin.project.edit', $project->id))
            ->assertOk()
            ->assertSee('Edit Project')
            ->assertSee(route('admin.project.update', $project->id))
            ->assertSee('Aplikasi Sekolah')
            ->assertSee('Ganti Gambar')
            ->assertSee('_method');
    }
}
