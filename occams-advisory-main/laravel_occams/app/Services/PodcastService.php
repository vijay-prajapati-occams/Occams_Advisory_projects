<?php

namespace App\Services;

use App\Models\Podcast;

class PodcastService
{
	public static function getPodcasts($data)
	{
		$orderBy = "";
        $conditions = [];

        if( isset($data['filter']) && $data['filter'] == "recommended" ) {
            array_push($conditions, ['podcasts.is_recommended', 1]);
        }

        if( !empty($data['topic']) ) {
            array_push($conditions, ['podcast_categories.slug', $data['topic']]);
        }

        if( isset($data['sort']) && $data['sort'] == "newest" ) {
            $orderBy = "podcasts.created_at";
        }elseif( isset($data['sort']) && $data['sort'] == "popularity" ){
            $orderBy = "podcasts.play_count";
        }

        $podcasts = Podcast::join('podcast_categories', 'podcast_categories.id','podcasts.podcast_category_id')
            ->where('podcasts.active', 1)
            ->where($conditions)
            ->when($orderBy, function ($query) use ($orderBy) {
                return $query->orderBy($orderBy, 'DESC');
            })
            ->orderBy('podcasts.podcast_date', 'DESC')
            ->select('podcasts.*')
            ->paginate(8);

        return [
        	'podcasts' => $podcasts
        ];
	}
}
