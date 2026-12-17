<?php

namespace App\Http\Middleware;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'appName' => config('app.name', 'Abebe Getachew'),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'portfolio' => fn () => [
                'owner' => config('portfolio.owner'),
                'education' => config('portfolio.education'),
                'venture' => config('portfolio.venture'),
                'capabilities' => config('portfolio.capabilities'),
                'socials' => config('portfolio.socials'),
                'hasProjects' => Schema::hasTable('projects') && Project::published()->exists(),
                'cvUrl' => $this->resolveCvUrl(),
                'images' => [
                    'portrait' => asset('images/abebe-portrait.jpg'),
                    'workspace' => asset('images/abebe-workspace.jpg'),
                    'blazeLogo' => asset('images/blaze-technology-logo.png'),
                ],
            ],
        ];
    }

    protected function resolveCvUrl(): ?string
    {
        if (! config('portfolio.cv.enabled', false)) {
            return null;
        }

        $relativePath = ltrim((string) config('portfolio.cv.public_path', ''), '/');

        if ($relativePath === '' || ! is_file(public_path($relativePath))) {
            return null;
        }

        return asset($relativePath);
    }
}
