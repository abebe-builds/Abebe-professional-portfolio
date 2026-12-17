<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_an_inertia_home_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->has('appName')
                ->has('flash')
                ->where('featuredProjects', [])
                ->where('portfolio.owner.name', 'Abebe Getachew')
                ->where('portfolio.owner.email', 'abebewubi1125@gmail.com')
                ->where('portfolio.owner.phone', '0970128268')
                ->where('portfolio.education.status', 'Fourth-year student')
                ->where('portfolio.education.expected_graduation', '2028')
                ->where('portfolio.hasProjects', false)
                ->where('portfolio.cvUrl', asset('cv/abebe-getachew-cv.pdf'))
                ->where('portfolio.images.portrait', asset('images/abebe-portrait.jpg'))
                ->where('portfolio.images.workspace', asset('images/abebe-workspace.jpg'))
                ->where('portfolio.images.blazeLogo', asset('images/blaze-technology-logo.png'))
                ->where('portfolio.capabilities.core', [
                    'PHP',
                    'Laravel',
                    'Vue.js',
                    'JavaScript',
                    'HTML',
                    'CSS',
                    'MySQL',
                ])
                ->where('portfolio.capabilities.additional', ['Python'])
                ->where('portfolio.socials.github.url', 'https://github.com/abebe-builds')
                ->where('portfolio.socials.linkedin.url', null)
            );
    }
}
