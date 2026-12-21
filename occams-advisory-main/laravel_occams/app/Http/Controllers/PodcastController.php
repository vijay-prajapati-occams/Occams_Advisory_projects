<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use App\Models\PodcastCategory;
use App\Services\PodcastService;
use Illuminate\Http\Request;

class PodcastController extends Controller
{
    public function index(Request $request)
    {
        session(['podcast_count' => [] ]);
        $result = PodcastService::getPodcasts($request->all());
        $data['podcasts'] = $result['podcasts'];
        $data['request'] = $request->all();
        $data['podcastCategories'] = PodcastCategory::where('active', 1)->get();

        return view('web.podcast-list', $data);
    }

    public function v1Index(Request $request)
    {
        session(['podcast_count' => [] ]);
        $result = PodcastService::getPodcasts($request->all());
        $data['podcasts'] = $result['podcasts'];
        $data['request'] = $request->all();
        $data['podcastCategories'] = PodcastCategory::where('active', 1)->get();

        return view('web.v1.podcast-list', $data);
    }

    public function show($slug)
    {
        $data['podcast'] = Podcast::where('slug', $slug)
            ->where('active', 1)
            ->firstOrFail();

        $data['similarPodcasts'] = Podcast::where('podcast_category_id', $data['podcast']['podcast_category_id'])
            ->where('id','!=',$data['podcast']['id'])
            ->where('active', 1)
            ->get();

        return view('web.podcast-details', $data);
    }

    public function podcastCount(Request $request, $id)
    {
        $podcastCount = session('podcast_count');

        if( !in_array($id, $podcastCount) ) {
            array_push($podcastCount, $id);
            session(['podcast_count' => $podcastCount ]);
            $podcast = Podcast::findOrFail($id);
            $podcast->increment('play_count');
        }

        $response['status'] = 200;
        $response['message'] = "OK";

        return response()->json($response);
    }
}
