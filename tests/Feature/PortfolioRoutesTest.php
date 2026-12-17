<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_renders_with_verified_identity(): void
    {
        $this->get('/about')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('About')
                ->where('portfolio.education.institution', 'Wollo University — Kombolcha Institute of Technology (KIOT)')
                ->where('portfolio.venture.organization', 'Blaze Technology')
                ->where('portfolio.cvUrl', asset('cv/abebe-getachew-cv.pdf'))
            );
    }

    public function test_cv_pdf_and_personal_images_exist_at_public_paths(): void
    {
        $this->assertFileExists(public_path('cv/abebe-getachew-cv.pdf'));
        $this->assertFileExists(public_path('images/abebe-portrait.jpg'));
        $this->assertFileExists(public_path('images/abebe-workspace.jpg'));
        $this->assertFileExists(public_path('images/blaze-technology-logo.png'));
    }

    public function test_contact_page_renders(): void
    {
        $this->get('/contact')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Contact')
                ->where('portfolio.owner.email', 'abebewubi1125@gmail.com')
                ->where('portfolio.owner.phone', '0970128268')
            );
    }

    public function test_projects_standby_index_renders_empty_without_placeholders(): void
    {
        $this->get('/projects')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Index')
                ->where('projects', [])
                ->where('portfolio.hasProjects', false)
            );
    }

    public function test_unpublished_project_returns_not_found(): void
    {
        $project = Project::create([
            'slug' => 'draft-system',
            'title' => 'Draft System',
            'summary' => 'Unpublished draft entry.',
            'is_published' => false,
        ]);

        $this->get('/projects/'.$project->slug)->assertNotFound();
    }

    public function test_published_project_renders_case_study_when_present(): void
    {
        $project = Project::create([
            'slug' => 'verified-system',
            'title' => 'Verified System',
            'summary' => 'Published system entry.',
            'stack' => ['Laravel', 'Vue.js', 'MySQL'],
            'is_published' => true,
            'featured' => true,
        ]);

        $this->get('/projects/'.$project->slug)
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Show')
                ->where('project.slug', 'verified-system')
                ->where('portfolio.hasProjects', true)
            );
    }
}
