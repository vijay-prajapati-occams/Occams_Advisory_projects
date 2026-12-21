<?php

namespace App\Http\Controllers;

use App\Helpers\Utils;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Services\InsightService;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    public function index(Request $request)
    {
        $result = InsightService::getInsights($request->all());
        $data['insightCategories'] = InsightCategory::where('active', 1)->get();
        $data['insights'] = $result['insights'];
        $data['request'] = $request->all();

        return view('web.insight-list', $data);
    }

    public function show(Request $request, $slug)
    {
        $data['insight'] = Insight::with(['insight_images'])
            ->where('slug', $slug)
            ->firstOrFail();

        Utils::isFree($data['insight']['is_free']);

        $data['insight']->increment('view_count');
        
        return view('web.insight-details', $data);

    }
}
