<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $project = Project::create([
            'judul' => 'Project Showcase Test',
            'slug' => 'project-showcase-test',
            'gambar' => 'project/showcase-test.jpg',
            'deskripsi' => 'Deskripsi project untuk pengujian.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeText($project->judul)
            ->assertSee(route('frontend.project.show', $project->slug));
    }
}
