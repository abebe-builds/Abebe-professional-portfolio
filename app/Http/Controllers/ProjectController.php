<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        $rawLayer = $request->string('layer')->trim()->lower()->toString();
        $layer = in_array($rawLayer, ['interface', 'application', 'persistence'], true) ? $rawLayer : null;

        $projects = Project::published()
            ->when($layer !== null, fn ($query) => $query->where('layer_focus', $layer))
            ->ordered()
            ->get()
            ->map(fn (Project $project): array => $project->toSummary())
            ->values();

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'activeLayer' => $layer,
        ]);
    }

    public function show(Project $project): Response
    {
        abort_unless($project->is_published, 404);

        $nextProject = Project::published()
            ->where('id', '!=', $project->id)
            ->ordered()
            ->first();

        return Inertia::render('Projects/Show', [
            'project' => $project->toCaseStudy(),
            'nextProject' => $nextProject?->toSummary(),
        ]);
    }
}
