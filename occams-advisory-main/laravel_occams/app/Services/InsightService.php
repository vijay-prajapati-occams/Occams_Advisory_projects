<?php

namespace App\Services;

use App\Models\Insight;

class InsightService
{
	public static function getInsights($data) 
	{
		$orderBy = "";
        $conditions = [];
        
        if( isset($data['filter']) && $data['filter'] == "recommended" ) {
            array_push($conditions, ['insights.is_recommended', 1]);
        }

        if( !empty($data['topic']) ) {
            array_push($conditions, ['insight_categories.slug', $data['topic']]);
        }

        if( isset($data['sort']) && $data['sort'] == "newest" ) {
            $orderBy = "insights.created_at";
        }elseif( isset($data['sort']) && $data['sort'] == "popularity" ){
            $orderBy = "insights.view_count";
        }

        $insights = Insight::with(['insight_images'])
            ->join('insight_categories', 'insight_categories.id','insights.insight_category_id')
            ->where('insights.active', 1)
            ->where($conditions)
            ->when($orderBy, function ($query) use ($orderBy) {
                return $query->orderBy($orderBy, 'DESC');
            })
            ->orderBy('insights.sequence', 'ASC')
            ->select('insights.*')
            ->paginate(9);

        return [
        	'insights' => $insights
        ];
	}
}