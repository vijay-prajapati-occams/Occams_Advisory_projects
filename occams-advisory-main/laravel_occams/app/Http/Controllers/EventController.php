<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventImage;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $conditions = [];

        if( !empty($request['category']) ) {
            array_push($conditions, ['event_categories.slug', $request['category']]);
        }

        if($request['sort'] == 'oldest'){
            $orderBy = "ASC";
        }else{
            $orderBy = "DESC";
        }

        $data['events'] = Event::where('events.active', 1)
            ->join('event_categories', 'event_categories.id','events.event_category_id')
            ->where($conditions)
            ->orderBy('event_date', $orderBy)
            ->select(['events.*'])
            ->paginate(10);

        $data['eventCategories'] = EventCategory::where('active', 1)->orderBy('sequence','asc')->get();
        return view('web.events.event-list', $data);
    }

    public function show($slug)
    {
        $data['event'] = Event::where('active', 1)->where('slug', $slug)->firstOrFail();

        $data['images'] = EventImage::where('event_id', $data['event']['id'])
            ->where('active', 1)
            ->orderBy('sequence', 'ASC')
            ->get();

        return view('web.events.event-details', $data);
    }
}
