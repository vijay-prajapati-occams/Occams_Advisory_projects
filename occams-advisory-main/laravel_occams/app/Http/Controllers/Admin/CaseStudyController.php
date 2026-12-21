<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\CaseStudyAuthor;
use App\Models\CaseStudyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CaseStudyController extends Controller
{
    public function index()
    {
        $caseStudies = CaseStudy::with('category')->orderBy('id', 'desc')->get();
        return view('admin.case-study.index', compact('caseStudies'));
    }

    public function export()
    {
        $caseStudies = CaseStudy::with('category')
            ->orderByDesc('case_study_date')
            ->orderByDesc('id')
            ->get();

        $fileName = 'case-studies-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $fileName,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($caseStudies) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Serial Number',
                'Case Study Title',
                'Publish Date',
                'Category',
                'Views',
                'URL',
            ]);

            foreach ($caseStudies as $index => $caseStudy) {
                $publishDate = $caseStudy->case_study_date
                    ? Carbon::parse($caseStudy->case_study_date)->format('Y-m-d')
                    : optional($caseStudy->created_at)->format('Y-m-d');

                fputcsv($handle, [
                    $index + 1,
                    $caseStudy->name,
                    $publishDate,
                    $caseStudy->category->name ?? 'Uncategorized',
                    $caseStudy->play_count,
                    route('case-study.show', $caseStudy->slug),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function create()
    {
        Utils::hasPermission('create');

        $categories = CaseStudyCategory::all();
        $authors = CaseStudyAuthor::where('status', 'active')->get();
        return view('admin.case-study.create', compact('categories', 'authors'));
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $htmlContent = $this->buildOverviewPayload($request);

        $request->validate([
            'name' => 'required|unique:case_studies,name',
            'category_id' => 'required|exists:case_study_categories,id',
            'sequence' => 'required|integer',
            'active' => 'boolean',
            'is_recommended' => 'boolean',
            'video_file' => 'nullable|file|mimes:mp4',
            'thumbnail' => 'required|file|image',
            'case_study_date' => 'nullable|date',
            'created_by' => 'required|exists:case_study_authors,id',
        ]);

        $caseStudy = new CaseStudy();
        $caseStudy->name = $request->name;
        $caseStudy->slug = Utils::slug($request->name);
        $caseStudy->case_study_category_id = $request->category_id;
        $caseStudy->sequence = $request->sequence;
        $caseStudy->case_study_date = $request->filled('case_study_date') ? $request->case_study_date : null;
        $caseStudy->description = $request->description;
        $caseStudy->overview = json_encode($htmlContent);
        $caseStudy->seo_title = $request->seo_title;
        $caseStudy->seo_keywords = $request->seo_keywords;
        $caseStudy->seo_description = $request->seo_description;
        $caseStudy->is_recommended = $request->is_recommended;
        $caseStudy->active = $request->status ?? 0;
        $caseStudy->created_by = $request->created_by;
        $caseStudy->save();

        if ($request->hasFile('video_file')) {
            $caseStudy->video_path = $request->file('video_file')->store('uploads/case-studies/case-study-' . $caseStudy->id . '/videos');
        }

        $caseStudy->thumbnail = $request->file('thumbnail')->store('uploads/case-studies/case-study-' . $caseStudy->id . '/images');
        $caseStudy->save();

        $request->session()->flash('success', 'Case study added successfully!');

        return response()->json([
            'status' => 200,
            'message' => 'Case study added successfully!',
        ]);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $caseStudy = CaseStudy::findOrFail($id);
        $categories = CaseStudyCategory::all();
        $authors = CaseStudyAuthor::where('status', 'active')->get();
        return view('admin.case-study.edit', compact('caseStudy', 'categories', 'authors'));
    }

    public function updateStatus(Request $request, $id)
    {
        Utils::hasPermission('publish');

        $caseStudy = CaseStudy::findOrFail($id);
        $caseStudy->active = $request['active'];
        $caseStudy->save();

        return response()->json([
            'status' => 200,
            'message' => 'Case study updated successfully!',
        ]);
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $htmlContent = $this->buildOverviewPayload($request);

        $request->validate([
            'name' => 'required|unique:case_studies,name,' . $id,
            'category_id' => 'required|exists:case_study_categories,id',
            'sequence' => 'required|integer',
            'is_recommended' => 'boolean',
            'active' => 'boolean',
            'video_file' => 'nullable|file|mimes:mp4',
            'thumbnail' => 'nullable|file|image',
            'case_study_date' => 'nullable|date',
            'created_by' => 'required|exists:case_study_authors,id',
        ]);

        $caseStudy = CaseStudy::findOrFail($id);
        $caseStudy->name = $request->name;
        $caseStudy->slug = Utils::slug($request->name);
        $caseStudy->case_study_category_id = $request->category_id;
        $caseStudy->sequence = $request->sequence;
        $caseStudy->case_study_date = $request->filled('case_study_date') ? $request->case_study_date : null;
        $caseStudy->description = $request->description;
        $caseStudy->overview = json_encode($htmlContent);
        $caseStudy->seo_title = $request->seo_title;
        $caseStudy->seo_keywords = $request->seo_keywords;
        $caseStudy->seo_description = $request->seo_description;
        $caseStudy->is_recommended = $request->is_recommended;
        $caseStudy->active = $request->status ?? $caseStudy->active;
        $caseStudy->created_by = $request->created_by;

        if ($request->hasFile('video_file')) {
            $caseStudy->video_path = $request->file('video_file')->store('uploads/case-studies/case-study-' . $caseStudy->id . '/videos');
        }

        if ($request->hasFile('thumbnail')) {
            $caseStudy->thumbnail = $request->file('thumbnail')->store('uploads/case-studies/case-study-' . $caseStudy->id . '/images');
        }

        $caseStudy->save();

        $request->session()->flash('success', 'Case study updated successfully!');

        return response()->json([
            'status' => 200,
            'message' => 'Case study updated successfully!',
        ]);
    }

    public function destroy($id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        $caseStudy->delete();

        return response()->json(['success' => 'Case study deleted successfully.']);
    }

    private function buildOverviewPayload(Request $request): array
    {
        $htmlContent = [];

        if (!empty($request->sections) && is_array($request->sections)) {
            foreach ($request->sections as $section) {
                if (isset($section['content'])) {
                    $section['content'] = trim($section['content']);
                }
            }
            $htmlContent['sections'] = $request->sections;
        }

        if (!empty($request->overview)) {
            $htmlContent['html_content'] = trim($request->overview);
        }

        return $htmlContent;
    }
}
