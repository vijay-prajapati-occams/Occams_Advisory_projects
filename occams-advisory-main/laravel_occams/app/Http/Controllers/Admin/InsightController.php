<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insight;
use App\Models\InsightImage;
use App\Models\InsightCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Utils;
use App\Http\Repositories\AdminRepo;
use Illuminate\Support\Facades\Mail;

class InsightController extends Controller
{
    public function index()
    {
        $insights = Insight::join('insight_categories', 'insight_categories.id', 'insights.insight_category_id')
            ->select(['insights.*', 'insight_categories.name as category_name'])
            ->get();
        return view('admin.insight.index', compact('insights'));
    }

    public function create()
    {
        Utils::hasPermission('create');

        $data['categories'] = InsightCategory::where('active', 1)->get();
        return view('admin.insight.create', $data);
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|unique:insights,name',
            'sequence' => 'required|integer',
            'images' => 'required',
            'images.*' => 'required|image',
            'img_sequence.*' => 'required|integer',
            'active' => 'boolean',
            'free' => 'boolean',
        ]);

        $slug = Str::slug($request['name'], '-');

        $insight = new Insight();
        $insight->name = $request['name'];
        $insight->slug = $slug;
        $insight->seo_title = $request['seo_title'];
        $insight->seo_keywords = $request['seo_keywords'];
        $insight->seo_description = $request['seo_description'];
        $insight->sequence = $request['sequence'];
        $insight->insight_category_id = $request['insight_category_id'];
        $insight->video_url = $request['video_url'];
        $insight->is_free = $request['free'];
        $insight->active = $request['active'] ?? 0;
        $insight->created_by = Auth::id();
        $insight->save();

        foreach ($request->file('images') as $key => $image) 
        {
            $imagePath = $image->store('uploads/insights/insight-'.$insight->id);

            $insightImage = new InsightImage;
            $insightImage->insight_id = $insight->id;
            $insightImage->image_path = $imagePath;
            $insightImage->sequence = $request['img_sequence'][$key];
            $insightImage->active = 1;
            $insightImage->save();
        }

        /** BEGIN send email to admin users */
        $adminUserEmails = AdminRepo::getUsersByRole('Full Access')['adminUsers']->pluck('email')->toArray();
        $emailData = [
            'insight' => $insight,
            'admin' => Auth::user(),
        ];
        Mail::send('emails.admin.insight_created', $emailData, function($message) use ($adminUserEmails) {
            $message->to($adminUserEmails);

            $message->subject('New Insight Added');
        });
        /** END send email to admin users */

        $request->session()->flash('success', 'Insight added successfully!');

        $response['status'] = 200;
        $response['message'] = "Insight added successfully!";
        return response()->json($response);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $insight = Insight::findOrFail($id);
        $insightImages = InsightImage::where('insight_id', $id)->orderBy('sequence', 'ASC')->get();

        $data['insight'] = $insight;
        $data['insightImages'] = $insightImages;
        $data['categories'] = InsightCategory::where('active', 1)->get();
        return view('admin.insight.edit', $data);
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|unique:insights,name,' . $id,
            'sequence' => 'required|integer',
            'status' => 'boolean',
            'images.*' => 'nullable|image',
            'img_sequence.*' => 'required|integer',
        ]);

        $slug = Str::slug($request['name'], '-');

        $insight = Insight::findOrFail($id);
        $insight->name = $request['name'];
        $insight->slug = $slug;
        $insight->seo_title = $request['seo_title'];
        $insight->seo_keywords = $request['seo_keywords'];
        $insight->seo_description = $request['seo_description'];
        $insight->sequence = $request['sequence'];
        $insight->insight_category_id = $request['insight_category_id'];
        $insight->video_url = $request['video_url'];
        $insight->is_free = $request['free'];
        $insight->active = $request['active'] ?? $insight['active'];
        $insight->save();

        if($request['images']) 
        {
            foreach ($request->file('images') as $key => $image) 
            {
                $imagePath = $image->store('uploads/insights/insight-'.$id);

                $insightImage = new InsightImage;
                $insightImage->insight_id = $id;
                $insightImage->image_path = $imagePath;
                $insightImage->sequence = $request['img_sequence'][$key];
                $insightImage->active = 1;
                $insightImage->save();
            }
        }

        $request->session()->flash('success', 'Insight updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Insight updated successfully!";
        return response()->json($response);
    }

    public function updateStatus(Request $request, $id)
    {
        Utils::hasPermission('publish');

        $user = Insight::findOrFail($id);
        $user->active = $request['active'];
        $user->save();

        $response['status'] = 200;
        $response['message'] = "Insight updated successfully!";

        return response()->json($response);
    }

    public function updateAccess(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $user = Insight::findOrFail($id);
        $user->is_free = $request['is_free'];
        $user->save();

        $response['status'] = 200;
        $response['message'] = "Insight updated successfully!";

        return response()->json($response);
    }

    public function updateInsightImages(Request $request)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'status.*' => 'required|boolean',
            'img_sequence.*' => 'required|integer',
        ]);

        $imgSequence = $request['img_sequence'];
        $status = $request['status'];

        foreach($imgSequence as $insightImageId => $sequence)
        {
            $insightImage = InsightImage::find($insightImageId);
            $insightImage->sequence = $sequence;
            $insightImage->active = $status[$insightImageId];
            $insightImage->save();
        }

        $request->session()->flash('success', 'Insight images updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Insight images updated successfully!";
        return response()->json($response);
    }

    public function destroy(Insight $insight)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
