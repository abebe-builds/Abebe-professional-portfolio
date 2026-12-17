<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $featuredProjects = Project::published()
            ->featured()
            ->ordered()
            ->get()
            ->map(fn (Project $project): array => $project->toSummary())
            ->values();

        return Inertia::render('Home', [
            'featuredProjects' => $featuredProjects,
        ]);
    }
}
