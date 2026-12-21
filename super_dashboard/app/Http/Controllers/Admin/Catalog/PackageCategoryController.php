<?php

namespace App\Http\Controllers\Admin\Catalog;

use App\Actions\Catalog\TouchAgencies;
use App\Enums\PackageStatus;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Catalog\SaveCategoryRequest;
use App\Models\PackageCategory;
use App\Sections\SectionRegistry;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Package Categories: the shared taxonomy of the master catalogue (Honeymoon, Family, Luxury, …).
 */
class PackageCategoryController extends AdminController
{
    public function index(): Response
    {
        $this->authorizePermission('catalog.view');

        $categories = PackageCategory::query()
            ->withCount(['packages', 'packages as published_packages_count' => fn ($q) => $q->where('status', PackageStatus::Published)])
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->map(fn (PackageCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'icon' => $category->icon,
                'is_active' => $category->is_active,
                'packages_count' => $category->packages_count,
                'published_packages_count' => $category->published_packages_count,
            ]);

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'icons' => SectionRegistry::ICONS,
        ]);
    }

    public function store(SaveCategoryRequest $request, AuditLogger $audit): RedirectResponse
    {
        $category = PackageCategory::create([
            ...$request->payload(),
            'sort_order' => ((int) PackageCategory::max('sort_order')) + (PackageCategory::exists() ? 1 : 0),
        ]);
        $audit->record('package_category.created', "Package category \"{$category->name}\" created", $category);

        return back()->with('success', "{$category->name} was added.");
    }

    public function update(SaveCategoryRequest $request, PackageCategory $category, TouchAgencies $touch, AuditLogger $audit): RedirectResponse
    {
        $category->update($request->payload());

        if ($category->wasChanged()) {
            $audit->record('package_category.updated', "Package category \"{$category->name}\" updated", $category);
            $touch->forCategory($category);
        }

        return back()->with('success', "{$category->name} saved.");
    }

    /** Drag-and-drop ordering: the posted ids become positions 0..n; unknown ids are ignored. */
    public function reorder(Request $request): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:500'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $existing = PackageCategory::query()->orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $listed = array_values(array_intersect($data['ids'], $existing));
        $ordered = [...$listed, ...array_values(array_diff($existing, $listed))];

        foreach ($ordered as $position => $id) {
            PackageCategory::query()->whereKey($id)->update(['sort_order' => $position]);
        }

        return back()->with('success', 'Category order saved.');
    }

    public function destroy(PackageCategory $category, AuditLogger $audit): RedirectResponse
    {
        $this->authorizePermission('catalog.manage');

        $packages = $category->packages()->count();

        if ($packages > 0) {
            return back()->with('error', "{$category->name} cannot be deleted: {$packages} ".Str::plural('package', $packages).' '.($packages === 1 ? 'uses' : 'use').' it. Move those packages to another category first, or deactivate the category.');
        }

        $name = $category->name;
        $category->delete();
        $audit->record('package_category.deleted', "Package category \"{$name}\" deleted", $category);

        return back()->with('success', "{$name} was deleted.");
    }
}
