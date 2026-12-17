<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_renders_core_routes_without_empty_projects(): void
    {
        $response = $this->get('/sitemap.xml');

        $response
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee(route('home'), false)
            ->assertSee(route('about'), false)
            ->assertSee(route('contact'), false)
            ->assertDontSee(route('projects.index'), false);
    }

    public function test_sitemap_includes_published_projects_when_available(): void
    {
        $published = Project::create([
            'slug' => 'published-app',
            'title' => 'Published App',
            'summary' => 'A verified published system.',
            'is_published' => true,
        ]);

        $draft = Project::create([
            'slug' => 'draft-app',
            'title' => 'Draft App',
            'summary' => 'An unpublished draft.',
            'is_published' => false,
        ]);

        $response = $this->get('/sitemap.xml');

        $response
            ->assertStatus(200)
            ->assertSee(route('projects.index'), false)
            ->assertSee(route('projects.show', $published), false)
            ->assertDontSee(route('projects.show', $draft), false);
    }
}
