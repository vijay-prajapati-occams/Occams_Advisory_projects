<?php

namespace App\Http\Controllers\Admin\Content;

use App\Actions\Content\SectionEditor;
use App\Enums\SectionType;
use App\Http\Controllers\Admin\AdminController;
use App\Models\Agency;
use App\Models\PageSection;
use App\Models\WebsitePage;
use App\Sections\SectionRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * JSON endpoints behind the page builder. Every call edits the DRAFT only and answers with the
 * fresh section, the section order and the page's draft state, so the builder never has to reload.
 */
class PageSectionController extends AdminController
{
    public function __construct(
        private readonly SectionEditor $editor,
        private readonly SectionRegistry $registry,
    ) {}

    public function store(Request $request, Agency $agency, WebsitePage $page): JsonResponse
    {
        $this->guard($agency, $page);

        $data = $request->validate([
            'type' => ['required', 'string', Rule::enum(SectionType::class)],
            'after' => ['nullable', 'integer'],
        ]);

        $section = $this->editor->add($page, $data['type'], $data['after'] ?? null);

        return $this->respond($agency, $page, $section, 201);
    }

    /** Save a section's content. 422 errors are keyed by field path ("data.slides.0.cta_url"). */
    public function update(Request $request, Agency $agency, WebsitePage $page, PageSection $section): JsonResponse
    {
        $this->guard($agency, $page, $section);

        $request->validate(['data' => ['present', 'array']]);

        $section = $this->editor->update($agency, $page, $section, $request->input('data'));

        return $this->respond($agency, $page, $section);
    }

    /** Label + visibility switches. */
    public function settings(Request $request, Agency $agency, WebsitePage $page, PageSection $section): JsonResponse
    {
        $this->guard($agency, $page, $section);

        $attributes = $request->validate([
            'label' => ['sometimes', 'nullable', 'string', 'max:120'],
            'is_visible' => ['sometimes', 'boolean'],
            'hide_on_mobile' => ['sometimes', 'boolean'],
            'hide_on_desktop' => ['sometimes', 'boolean'],
        ]);

        $section = $this->editor->settings($page, $section, $attributes);

        return $this->respond($agency, $page, $section);
    }

    public function reorder(Request $request, Agency $agency, WebsitePage $page): JsonResponse
    {
        $this->guard($agency, $page);

        $data = $request->validate([
            'ids' => ['required', 'array', 'max:'.SectionEditor::MAX_SECTIONS],
            'ids.*' => ['integer'],
        ]);

        $this->editor->reorder($page, $data['ids']);

        return $this->respond($agency, $page);
    }

    public function duplicate(Agency $agency, WebsitePage $page, PageSection $section): JsonResponse
    {
        $this->guard($agency, $page, $section);

        $copy = $this->editor->duplicate($page, $section);

        return $this->respond($agency, $page, $copy, 201);
    }

    public function destroy(Agency $agency, WebsitePage $page, PageSection $section): JsonResponse
    {
        $this->guard($agency, $page, $section);

        $this->editor->delete($page, $section);

        return $this->respond($agency, $page);
    }

    /** Permission + ownership: the page must belong to the agency and the section to the page. */
    private function guard(Agency $agency, WebsitePage $page, ?PageSection $section = null): void
    {
        $this->authorizeAgency($agency, 'content.manage');

        abort_unless($page->agency_id === $agency->id, 404);
        abort_if($section !== null && ($section->website_page_id !== $page->id || $section->agency_id !== $agency->id), 404);
    }

    private function respond(Agency $agency, WebsitePage $page, ?PageSection $section = null, int $status = 200): JsonResponse
    {
        $page->refresh();

        return response()->json([
            'section' => $section ? ContentPresenter::section($section, $this->registry) : null,
            'order' => PageSection::query()->withoutGlobalScopes()->where('website_page_id', $page->id)
                ->orderBy('sort_order')->orderBy('id')->pluck('id'),
            'page' => ContentPresenter::draftState($page),
            'media' => (object) ($section ? ContentPresenter::media($agency, [$section], $this->registry) : []),
        ], $status);
    }
}
