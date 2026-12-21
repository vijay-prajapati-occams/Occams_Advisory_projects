<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Http\Repositories\AdminRepo;
use Illuminate\Support\Facades\Mail;
use App\Models\Blogposts;
use App\Models\BlogpostCategory;
use App\Models\BlogAuthors;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class BlogpostsController extends Controller
{
    public function index()
    {
        $blogposts = Blogposts::with('category')->orderBy('id','desc')->get();
        return view('admin.blogpost.index', compact('blogposts'));
    }

    public function export()
    {
        $blogposts = Blogposts::with('category')
            ->orderByDesc('blogpost_date')
            ->orderByDesc('id')
            ->get();

        $fileName = 'blogs-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $fileName,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($blogposts) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Serial Number',
                'Blog Title',
                'Blog Publish Date',
                'Blog Category',
                'Popularity',
                'Blog URL',
            ]);

            foreach ($blogposts as $index => $blogpost) {
                $publishDate = $blogpost->blogpost_date
                    ? Carbon::parse($blogpost->blogpost_date)->format('Y-m-d')
                    : optional($blogpost->created_at)->format('Y-m-d');

                fputcsv($handle, [
                    $index + 1,
                    $blogpost->name,
                    $publishDate,
                    $blogpost->category->name ?? 'Uncategorized',
                    $blogpost->play_count,
                    route('blog.show', $blogpost->slug),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function create(Request $request)
    {   
        Utils::hasPermission('create');

        $categories = BlogpostCategory::all();
        $authors = BlogAuthors::where('status','active')->get();
        return view('admin.blogpost.create', compact('categories','authors'));
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');
        // $html_content_array = [];
        // if(!empty($request->sections) && count($request->sections) > 0){
        //     $html_content_array['sections'] = $request->sections;
        // }

        // if($request->overview != ''){
        //     $html_content_array['html_content'] = $request->overview;
        // }

        $html_content_array = [];

        if (!empty($request->sections) && is_array($request->sections)) {
            // Sanitize or escape HTML content if needed
            foreach ($request->sections as $section) {
                if (isset($section['content'])) {
                    // $section['title'] = trim($section['title']);
                    $section['content'] = trim($section['content']);
                }
            }
            $html_content_array['sections'] = $request->sections;
        }

        if (!empty($request->overview)) {
            $html_content_array['html_content'] = trim($request->overview);
        }

        // Save as JSON string to DB
        $final_html_content = json_encode($html_content_array, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);


        // print_r(json_encode($final_html_content));exit;

        $request->validate([
            'name' => 'required|unique:blogposts',
            'category_id' => 'required|exists:blogpost_categories,id',
            'sequence' => 'required|integer',
            'active' => 'boolean',
            'is_recommended' => 'boolean',
            'video_file' => 'nullable|file|mimes:mp4',
            // 'thumbnail' => 'required|file|image',
            'podcast_date' => 'required|date',
            // 'description' => 'nullable',
            // 'overview' => 'required',
            'created_by' => 'required',
        ]);

        $blogposts = new Blogposts();
        $blogposts->name = $request->name;
        $blogposts->slug = Utils::slug($request->name);
        $blogposts->blogpost_category_id = $request->category_id;
        $blogposts->sequence = $request->sequence;
        $blogposts->blogpost_date = $request->podcast_date;
        $blogposts->description = $request->description;
        $blogposts->overview = json_encode($html_content_array);
        $blogposts->seo_title = $request->seo_title;
        $blogposts->seo_keywords = $request->seo_keywords;
        $blogposts->seo_description = $request->seo_description;
        $blogposts->is_recommended = $request->is_recommended;
        $blogposts->active = $request->status ?? 0;
        $blogposts->created_by = $request->created_by;
        // $blogposts->created_by = Auth::id();
        $blogposts->save();

        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('uploads/blogposts/blogposts-'.$blogposts->id.'/videos');
            $blogposts->video_path = $videoPath;
        }


        $thumbnailPath = $request->file('thumbnail')->store('uploads/blogposts/blogposts-'.$blogposts->id.'/images');
        $blogposts->thumbnail = $thumbnailPath;
        $blogposts->save();

        /** BEGIN send email to admin users */
        // $adminUserEmails = AdminRepo::getUsersByRole('Full Access')['adminUsers']->pluck('email')->toArray();
        // $emailData = [
        //     'podcast' => $podcast,
        //     'admin' => Auth::user(),
        // ];
        // Mail::send('emails.admin.podcast_created', $emailData, function($message) use ($adminUserEmails) {
        //     $message->to($adminUserEmails);

        //     $message->subject('New Blogpost Added');
        // });
        /** END send email to admin users */

        $request->session()->flash('success', 'Blogpost added successfully!');

        $response['status'] = 200;
        $response['message'] = "Blogpost added successfully!";

        return response()->json($response);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $blogposts = Blogposts::findOrFail($id);
        $categories = BlogpostCategory::all();
        $authors = BlogAuthors::where('status','active')->get();
        return view('admin.blogpost.edit', compact('blogposts', 'categories','authors'));
    }

    public function updateStatus(Request $request, $id)
    {
        Utils::hasPermission('publish');

        $user = Blogposts::findOrFail($id);

        $user->active = $request['active'];
        $user->save();

        $response['status'] = 200;
        $response['message'] = "Blogpost updated successfully!";

        return response()->json($response);
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        // $html_content_array = [];
        // if(!empty($request->sections) && count($request->sections) > 0){
        //     $html_content_array['sections'] = $request->sections;
        // }

        // if($request->overview != ''){
        //     $html_content_array['html_content'] = $request->overview;
        // }

        $html_content_array = [];

        if (!empty($request->sections) && is_array($request->sections)) {
            // Sanitize or escape HTML content if needed
            foreach ($request->sections as $section) {
                if (isset($section['content'])) {
                    $section['content'] = trim($section['content']);
                }
            }
            $html_content_array['sections'] = $request->sections;
        }

        if (!empty($request->overview)) {
            $html_content_array['html_content'] = trim($request->overview);
        }

        // Save as JSON string to DB
        $final_html_content = json_encode($html_content_array, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // print_r(json_encode($final_html_content));exit;

        $request->validate([
            'name' => 'required|unique:blogposts,name,' . $id,
            'category_id' => 'required|exists:blogpost_categories,id',
            'sequence' => 'required|integer',
            'is_recommended' => 'boolean',
            'active' => 'boolean',
            'video_file' => 'nullable|file|mimes:mp4',
            'thumbnail' => 'nullable|file|image',
            'podcast_date' => 'required|date',
            // 'description' => 'required',
            // 'overview' => 'required',
            'created_by' => 'required',
        ]);

        $blogposts = Blogposts::findOrFail($id);
        $blogposts->name = $request->name;
        $blogposts->slug = Utils::slug($request->name);
        $blogposts->blogpost_category_id = $request->category_id;
        $blogposts->sequence = $request->sequence;
        $blogposts->blogpost_date = $request->podcast_date;
        $blogposts->description = $request->description;
        // $blogposts->overview = $request->overview;
        $blogposts->overview = json_encode($html_content_array);
        $blogposts->seo_title = $request->seo_title;
        $blogposts->seo_keywords = $request->seo_keywords;
        $blogposts->seo_description = $request->seo_description;
        $blogposts->is_recommended = $request->is_recommended;
        $blogposts->active = $request->status ?? $blogposts['active'];
        $blogposts->created_by = $request->created_by;

        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('uploads/blogposts/blogposts-'.$blogposts->id.'/videos');
            $blogposts->video_path = $videoPath;
        }

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('uploads/blogposts/blogposts-'.$blogposts->id.'/images');
            $blogposts->thumbnail = $thumbnailPath;
        }

        $blogposts->save();

        $request->session()->flash('success', 'Blogpost updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Blogpost updated successfully!";

        return response()->json($response);
    }

    public function destroy($id)
    {
        $delete_blog = Blogposts::findOrFail($id);
        $delete_blog->delete();
        return response()->json(['success' => 'Blogpost deleted successfully.']);
        // return redirect()->route('admin.blogpost.index')->with('success', 'Blogpost deleted successfully.');
    }
}
