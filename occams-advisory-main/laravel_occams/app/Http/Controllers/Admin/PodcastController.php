<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Http\Repositories\AdminRepo;
use Illuminate\Support\Facades\Mail;
use App\Models\Podcast;
use App\Models\PodcastCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PodcastController extends Controller
{
    public function index()
    {
        $podcasts = Podcast::with('category')->get();
        return view('admin.podcast.index', compact('podcasts'));
    }

    public function create(Request $request)
    {   
        Utils::hasPermission('create');

        $categories = PodcastCategory::all();
        return view('admin.podcast.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|unique:podcasts',
            'category_id' => 'required|exists:podcast_categories,id',
            'sequence' => 'required|integer',
            'active' => 'boolean',
            'is_recommended' => 'boolean',
            'video_file' => 'nullable|file|mimes:mp4',
            'thumbnail' => 'required|file|image',
            'podcast_date' => 'required|date',
            'description' => 'nullable',
            'overview' => 'required',
            'youtube_url' => 'nullable|url',
        ]);

        $podcast = new Podcast();
        $podcast->name = $request->name;
        $podcast->slug = Utils::slug($request->name);
        $podcast->podcast_category_id = $request->category_id;
        $podcast->sequence = $request->sequence;
        $podcast->podcast_date = $request->podcast_date;
        $podcast->description = $request->description;
        $podcast->overview = $request->overview;
        $podcast->seo_title = $request->seo_title;
        $podcast->seo_keywords = $request->seo_keywords;
        $podcast->seo_description = $request->seo_description;
        $podcast->is_recommended = $request->is_recommended;
        $podcast->active = $request->status ?? 0;
        $podcast->youtube_url = $request->filled('youtube_url') ? $request->youtube_url : null;
        $podcast->created_by = Auth::id();
        $podcast->save();

        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('uploads/podcasts/podcast-'.$podcast->id.'/videos');
            $podcast->video_path = $videoPath;
            $podcast->youtube_url = null;
        }


        $thumbnailPath = $request->file('thumbnail')->store('uploads/podcasts/podcast-'.$podcast->id.'/images');
        $podcast->thumbnail = $thumbnailPath;
        $podcast->save();

        /** BEGIN send email to admin users */
        $adminUserEmails = AdminRepo::getUsersByRole('Full Access')['adminUsers']->pluck('email')->toArray();
        $emailData = [
            'podcast' => $podcast,
            'admin' => Auth::user(),
        ];
        Mail::send('emails.admin.podcast_created', $emailData, function($message) use ($adminUserEmails) {
            $message->to($adminUserEmails);

            $message->subject('New Podcast Added');
        });
        /** END send email to admin users */

        $request->session()->flash('success', 'Podcast added successfully!');

        $response['status'] = 200;
        $response['message'] = "Podcast added successfully!";

        return response()->json($response);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $podcast = Podcast::findOrFail($id);
        $categories = PodcastCategory::all();
        return view('admin.podcast.edit', compact('podcast', 'categories'));
    }

    public function updateStatus(Request $request, $id)
    {
        Utils::hasPermission('publish');

        $user = Podcast::findOrFail($id);

        $user->active = $request['active'];
        $user->save();

        $response['status'] = 200;
        $response['message'] = "Podcast updated successfully!";

        return response()->json($response);
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|unique:podcasts,name,' . $id,
            'category_id' => 'required|exists:podcast_categories,id',
            'sequence' => 'required|integer',
            'is_recommended' => 'boolean',
            'active' => 'boolean',
            'video_file' => 'nullable|file|mimes:mp4',
            'thumbnail' => 'nullable|file|image',
            'podcast_date' => 'required|date',
            'description' => 'required',
            'overview' => 'required',
            'youtube_url' => 'nullable|url',
        ]);

        $podcast = Podcast::findOrFail($id);
        $podcast->name = $request->name;
        $podcast->slug = Utils::slug($request->name);
        $podcast->podcast_category_id = $request->category_id;
        $podcast->sequence = $request->sequence;
        $podcast->podcast_date = $request->podcast_date;
        $podcast->description = $request->description;
        $podcast->overview = $request->overview;
        $podcast->seo_title = $request->seo_title;
        $podcast->seo_keywords = $request->seo_keywords;
        $podcast->seo_description = $request->seo_description;
        $podcast->is_recommended = $request->is_recommended;
        $podcast->active = $request->status ?? $podcast['active'];
        $podcast->youtube_url = $request->filled('youtube_url') ? $request->youtube_url : null;

        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('uploads/podcasts/podcast-'.$podcast->id.'/videos');
            $podcast->video_path = $videoPath;
            $podcast->youtube_url = null;
        }

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('uploads/podcasts/podcast-'.$podcast->id.'/images');
            $podcast->thumbnail = $thumbnailPath;
        }

        $podcast->save();

        $request->session()->flash('success', 'Podcast updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Podcast updated successfully!";

        return response()->json($response);
    }

    public function destroy(Podcast $podcast)
    {
        Utils::hasPermission('delete');

        $podcast->delete();
        return redirect()->route('admin.podcasts.index')->with('success', 'Podcast deleted successfully.');
    }
}
