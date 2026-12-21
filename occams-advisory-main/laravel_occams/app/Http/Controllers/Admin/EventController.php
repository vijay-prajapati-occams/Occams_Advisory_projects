<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventImage;
use Illuminate\Http\Request;
use App\Helpers\Utils;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['events'] = Event::all();
        return view('admin.event.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Utils::hasPermission('create');

        $data['categories'] = EventCategory::where('active', 1)->get();
        return view('admin.event.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'event_name' => 'required|unique:events',
            'slug' => 'required|alpha_dash|unique:events',
            'event_category_id' => 'required',
            'event_date' => 'required|date',
            'location' => 'required',
            'short_desc' => 'required',
            'long_desc' => 'required',
            'thumbnail' => 'required|image',
            'banner_img' => 'required|image',
            'registration_link' => 'nullable|url',
            'registration_expires_at' => 'nullable|date',
            'active' => 'boolean',
            'images' => 'nullable',
            'images.*' => 'nullable|image',
            'img_sequence.*' => 'nullable|integer',
        ]);

        // insert into events
        $event = new Event;
        $event->event_name = $request['event_name'];
        $event->slug = $request['slug'];
        $event->event_category_id = $request['event_category_id'];
        $event->event_date = date('Y-m-d 23:59:59', strtotime($request['event_date']));
        $event->location = $request['location'];
        $event->short_desc = $request['short_desc'];
        $event->long_desc = $request['long_desc'];
        $event->registration_link = $request['registration_link'];
        $event->registration_expires_at = date('Y-m-d 23:59:59', strtotime($request['registration_expires_at']));
        $event->seo_title = $request['seo_title'];
        $event->seo_keywords = $request['seo_keywords'];
        $event->seo_description = $request['seo_description'];
        $event->active = $request['active'] ?? 0;
        $event->save();

        $thumbnailPath = $request->file('thumbnail')->store('uploads/events/event-'.$event->id);
        $bannerPath = $request->file('banner_img')->store('uploads/events/event-'.$event->id);

        $event->thumbnail = $thumbnailPath;
        $event->banner_img = $bannerPath;
        $event->save();

        // insert into event_images
        if($request['images'])
        {
            foreach ($request->file('images') as $key => $image) 
            {
                $imagePath = $image->store('uploads/events/event-'.$event->id);
    
                $eventImage = new EventImage;
                $eventImage->event_id = $event->id;
                $eventImage->image_path = $imagePath;
                $eventImage->sequence = $request['img_sequence'][$key];
                $eventImage->active = 1;
                $eventImage->save();
            }
        }

        $request->session()->flash('success', 'Event added successfully!');

        $response['status'] = 200;
        $response['message'] = 'Event created successfully!';
        
        return response()->json($response);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Utils::hasPermission('edit');

        $data['categories'] = EventCategory::where('active', 1)->get();
        $data['eventImages'] = EventImage::where('event_id', $id)->orderBy('sequence', 'ASC')->get();
        $data['event'] = Event::findOrFail($id);
        return view('admin.event.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'event_name' => 'required|unique:events,event_name,'.$id,
            'slug' => 'required|unique:events,slug,'.$id,
            'event_category_id' => 'required',
            'event_date' => 'required|date',
            'location' => 'required',
            'short_desc' => 'required',
            'long_desc' => 'required',
            'thumbnail' => 'nullable|image',
            'banner_img' => 'nullable|image',
            'registration_link' => 'nullable|url',
            'registration_expires_at' => 'required|date',
            'active' => 'boolean',
            'images' => 'nullable',
            'images.*' => 'nullable|image',
            'img_sequence.*' => 'nullable|integer',
        ]);


        $event = Event::findOrFail($id);
        $event->event_name = $request['event_name'];
        $event->slug = $request['slug'];
        $event->event_category_id = $request['event_category_id'];
        $event->event_date = date('Y-m-d 23:59:59', strtotime($request['event_date']));
        $event->location = $request['location'];
        $event->short_desc = $request['short_desc'];
        $event->long_desc = $request['long_desc'];
        $event->registration_link = $request['registration_link'];
        $event->registration_expires_at = date('Y-m-d 23:59:59', strtotime($request['registration_expires_at']));
        $event->seo_title = $request['seo_title'];
        $event->seo_keywords = $request['seo_keywords'];
        $event->seo_description = $request['seo_description'];
        $event->active = $request['active'] ?? $event['active'];
        
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('uploads/events/event-'.$event->id);
            $event->thumbnail = $thumbnailPath;
        }

        if ($request->hasFile('banner_img')) {
            $bannerPath = $request->file('banner_img')->store('uploads/events/event-'.$event->id);
            $event->banner_img = $bannerPath;
        }
        
        $event->save();

        // insert into event_images
        if($request['images'])
        {
            foreach ($request->file('images') as $key => $image) 
            {
                $imagePath = $image->store('uploads/events/event-'.$event->id);
    
                $eventImage = new EventImage;
                $eventImage->event_id = $event->id;
                $eventImage->image_path = $imagePath;
                $eventImage->sequence = $request['img_sequence'][$key];
                $eventImage->active = 1;
                $eventImage->save();
            }
        }

        $request->session()->flash('success', 'Event updated successfully!');

        $response['status'] = 200;
        $response['message'] = 'Event updated successfully!';
        
        return response()->json($response);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateEventImages(Request $request)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'status.*' => 'required|boolean',
            'img_sequence.*' => 'required|integer',
        ]);

        $imgSequence = $request['img_sequence'];
        $status = $request['status'];

        foreach($imgSequence as $eventImageId => $sequence)
        {
            $eventImage = EventImage::find($eventImageId);
            $eventImage->sequence = $sequence;
            $eventImage->active = $status[$eventImageId];
            $eventImage->save();
        }

        $request->session()->flash('success', 'Event images updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Event images updated successfully!";
        return response()->json($response);
    }
}
