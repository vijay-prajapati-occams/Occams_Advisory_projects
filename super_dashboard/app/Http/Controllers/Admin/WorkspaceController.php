<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agency;
use App\Support\Admin\TableQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Entry points for the per-agency tools in the sidebar (Branding Manager, Homepage Builder,
 * Page Manager, SEO Manager). They open for the agency the user worked on last, or show a picker.
 */
class WorkspaceController extends AdminController
{
    /** tool => [route name, required permission, title, description] */
    public const array TOOLS = [
        'branding' => ['admin.agencies.branding.edit', 'content.manage', 'Branding Manager', 'Logo, colours, fonts and header / footer styles.'],
        'builder' => ['admin.agencies.builder.home', 'content.manage', 'Homepage Builder', 'Arrange and edit the sections of the homepage.'],
        'pages' => ['admin.agencies.pages.index', 'content.manage', 'Website Page Manager', 'Pages, navigation menus and publishing.'],
        'seo' => ['admin.agencies.seo.edit', 'seo.manage', 'SEO Manager', 'Titles, descriptions, indexing and sitemap settings.'],
        'packages' => ['admin.agencies.packages.index', 'agencies.update', 'Package assignments', 'Assigned packages, order, featured flags and price overrides.'],
    ];

    public function go(Request $request, string $tool): RedirectResponse|Response
    {
        abort_unless(isset(self::TOOLS[$tool]), 404);

        [$routeName, $permission, $title, $description] = self::TOOLS[$tool];
        $this->authorizePermission($permission);

        $user = $request->user();

        // Explicit choice from the picker / agency switcher.
        if ($request->filled('agency')) {
            $agency = Agency::query()->accessibleBy($user)->findOrFail($request->integer('agency'));
            $request->session()->put('workspace.agency_id', $agency->id);

            return redirect()->route($routeName, $agency);
        }

        $remembered = $request->session()->get('workspace.agency_id');

        if ($remembered && ! $request->boolean('pick')) {
            $agency = Agency::query()->accessibleBy($user)->find($remembered);

            if ($agency) {
                return redirect()->route($routeName, $agency);
            }
        }

        $agencies = Agency::query()->accessibleBy($user)
            ->with(['theme:id,key,name', 'primaryDomain', 'branding.logo', 'branding.favicon'])
            ->orderBy('name')->get();

        if ($agencies->count() === 1) {
            return redirect()->route($routeName, $agencies->first());
        }

        return Inertia::render('Workspace/Pick', [
            'tool' => ['key' => $tool, 'title' => $title, 'description' => $description],
            'agencies' => $agencies->map(fn (Agency $agency) => [
                'id' => $agency->id,
                'name' => $agency->name,
                'host' => $agency->primaryDomain?->host,
                'status' => $agency->status->value,
                'theme' => $agency->theme?->name,
                'logo' => $agency->branding?->favicon?->url() ?? $agency->branding?->logo?->url(),
                'tokens' => $agency->tokens()->toArray(),
            ]),
        ]);
    }

    /** Global agency search for the top bar (⌘K). */
    public function search(Request $request): JsonResponse
    {
        $this->authorizePermission('agencies.view');

        $term = trim((string) $request->query('q', ''));

        $agencies = Agency::query()->accessibleBy($request->user())
            ->search($term)
            ->with(['primaryDomain', 'theme:id,name'])
            ->orderByRaw('case when lower(name) like ? then 0 else 1 end', [mb_strtolower($term).'%'])
            ->orderBy('name')
            ->limit(8)->get();

        return response()->json($agencies->map(fn (Agency $agency) => [
            'id' => $agency->id,
            'name' => $agency->name,
            'host' => $agency->primaryDomain?->host,
            'status' => $agency->status->value,
            'theme' => $agency->theme?->name,
        ]));
    }
}
