<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\CaseStudyCategory;
use App\Models\CaseStudyLike;
use App\Models\CaseStudyView;
use Illuminate\Http\Request;

class CaseStudyController extends Controller
{
    public function index(Request $request)
    {
        $categories = CaseStudyCategory::where('active', 1)->orderBy('sequence')->get();
        $caseStudies = CaseStudy::with('category', 'author')
            ->where('active', 1)
            ->orderByDesc('case_study_date')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        return view('web.case-study.case-study-list', compact('categories', 'caseStudies'));
    }

    public function fetch(Request $request)
    {
        $query = CaseStudy::with('category', 'author')->where('active', 1);

        if ($request->filled('category')) {
            $query->where('case_study_category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $this->applyCaseStudySort($query, $request->input('sort', 'newest'));

        $caseStudies = $query->take(6)->get();

        return response()->json([
            'posts' => view('web.case-study.post-list', compact('caseStudies'))->render(),
        ]);
    }

    public function loadMore(Request $request)
    {
        $offset = (int) $request->input('offset', 0);
        $limit = 6;

        $query = CaseStudy::with('category', 'author')->where('active', 1);

        if ($request->filled('category')) {
            $query->where('case_study_category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $total = (clone $query)->count();
        $this->applyCaseStudySort($query, $request->input('sort', 'newest'));

        $caseStudies = $query->skip($offset)
            ->take($limit)
            ->get();

        return response()->json([
            'posts' => view('web.case-study.post-list', compact('caseStudies'))->render(),
            'offset' => $offset + $caseStudies->count(),
            'hasMore' => ($offset + $caseStudies->count()) < $total,
        ]);
    }

    public function show(Request $request, CaseStudy $caseStudy)
    {
        abort_unless($caseStudy->active, 404);

        $ip = $request->ip();
        $alreadyViewed = CaseStudyView::where('case_study_id', $caseStudy->id)
            ->where('ip_address', $ip)
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if (!$alreadyViewed) {
            CaseStudyView::create([
                'case_study_id' => $caseStudy->id,
                'ip_address' => $ip,
            ]);

            $caseStudy->increment('play_count');
        }

        $caseStudy->load('category', 'author', 'likes');
        $caseStudy->is_liked = $caseStudy->likes->contains('ip_address', $ip);

        $latestCaseStudies = CaseStudy::with('category', 'author')
            ->where('id', '!=', $caseStudy->id)
            ->where('active', 1)
            ->orderByDesc('case_study_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $relatedCaseStudies = CaseStudy::with('category', 'author')
            ->where('id', '!=', $caseStudy->id)
            ->where('active', 1)
            ->where('case_study_category_id', $caseStudy->case_study_category_id)
            ->orderByDesc('case_study_date')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        if ($relatedCaseStudies->count() < 3) {
            $fallbackCaseStudies = CaseStudy::with('category', 'author')
                ->where('id', '!=', $caseStudy->id)
                ->where('active', 1)
                ->whereNotIn('id', $relatedCaseStudies->pluck('id'))
                ->orderByDesc('case_study_date')
                ->orderByDesc('id')
                ->take(3 - $relatedCaseStudies->count())
                ->get();

            $relatedCaseStudies = $relatedCaseStudies->merge($fallbackCaseStudies);
        }

        return view('web.case-study.case-study-detail', compact('caseStudy', 'latestCaseStudies', 'relatedCaseStudies'));
    }

    public function like(Request $request, $id)
    {
        $caseStudy = CaseStudy::findOrFail($id);
        $ip = $request->ip();

        $like = CaseStudyLike::where('case_study_id', $caseStudy->id)
            ->where('ip_address', $ip)
            ->first();

        if ($like) {
            $like->delete();
        } else {
            CaseStudyLike::create([
                'case_study_id' => $caseStudy->id,
                'ip_address' => $ip,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'likes' => $caseStudy->likes()->count(),
        ]);
    }

    private function applyCaseStudySort($query, string $sort): void
    {
        if ($sort === 'popularity') {
            $query->orderByDesc('play_count')->orderByDesc('id');
            return;
        }

        $query->orderByDesc('case_study_date')->orderByDesc('id');
    }
}
