<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => Carbon::now()->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('about'),
                'lastmod' => Carbon::now()->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('contact'),
                'lastmod' => Carbon::now()->toDateString(),
                'changefreq' => 'yearly',
                'priority' => '0.7',
            ],
        ];

        $projects = Project::published()->ordered()->get();

        if ($projects->isNotEmpty()) {
            $urls[] = [
                'loc' => route('projects.index'),
                'lastmod' => $projects->max('updated_at')?->toDateString() ?? Carbon::now()->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ];

            foreach ($projects as $project) {
                $urls[] = [
                    'loc' => route('projects.show', $project),
                    'lastmod' => $project->updated_at?->toDateString() ?? Carbon::now()->toDateString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.8',
                ];
            }
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
