<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\TeamGroup;
use App\Models\TeamGroupAuthor;
use App\Models\Author;
use App\Models\AuthorPublicationImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['authors'] = Author::all();
        return view('admin.author.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Utils::hasPermission('create');

        $data['groups'] = TeamGroup::where('active', 1)->orderBy('sequence', 'asc')->get();
        return view('admin.author.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|string|unique:authors|max:255',
            'designation' => 'required|string|max:255',
            'meet_url' => 'nullable|url',
            'linkedin_url' => 'required|url',
            'life_biography' => 'nullable|string',
            'industry_expertise.*.expertise' => 'required|string',
            'practice_focus.*.focus' => 'required|string',
            'education.*.education' => 'required|string',
            'professional_affiliations.*.title' => 'required|string',
            'professional_affiliations.*.subtitle' => 'required|string',
            'author_image' => 'required|file|image',
            'publication_images.*' => 'required|file|image',
            'publication_link.*' => 'required|url',
        ]);

        $author = new Author;
        $author->name = $request->name;
        $author->slug = Utils::slug($request->name);
        $author->designation = $request->designation;
        $author->meet_url = $request->meet_url;
        $author->linkedin_url = $request->linkedin_url;
        $author->popup_profile = $request->popup_profile;
        $author->active = 1;
        $author->life_biography = $request->life_biography;
        $author->industry_expertise = $request->industry_expertise ? json_encode(array_values($request->industry_expertise)) : null;
        $author->practice_focus = $request->practice_focus ? json_encode(array_values($request->practice_focus)) : null;
        $author->education = $request->education ? json_encode(array_values($request->education)) : null;
        $author->professional_affiliations = $request->professional_affiliations ? json_encode(array_values($request->professional_affiliations)) : null;
        $author->save();

        if ($request->hasFile('author_image')) {
            $path = $request->file('author_image')->store('uploads/authors/author-'.$author->id);
            $author->author_image = $path;
            $author->save();
        }

        if($request['publication_images']) 
        {
            foreach ($request->file('publication_images') as $key => $image) 
            {
                $imagePath = $image->store('uploads/authors/author-'.$author->id.'/publications');

                $publicationImg = new AuthorPublicationImage;
                $publicationImg->author_id = $author->id;
                $publicationImg->image_path = $imagePath;
                $publicationImg->image_link = $request['publication_link'][$key];
                $publicationImg->sequence = $key;
                $publicationImg->save();
            }
        }

        $this->authorGroups($author->id, $request['groups']);

        $request->session()->flash('success', 'Author added successfully!');
        
        $response['status'] = 200;
        $response['message'] = "Author added successfully!";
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

        $author = Author::findOrFail($id);

        $data['expertiseArr'] = json_decode($author['industry_expertise'],1);
        $data['focusArr'] = json_decode($author['practice_focus'],1);
        $data['educationArr'] = json_decode($author['education'],1);
        $data['affiliationArr'] = json_decode($author['professional_affiliations'],1);
        $data['author'] = $author;
        $data['publicationImages'] = AuthorPublicationImage::where('author_id', $id)->orderBy('sequence', 'asc')->get();
        $data['groups'] = TeamGroup::where('active', 1)->orderBy('sequence', 'asc')->get();
        $data['authorGroupIds'] = TeamGroupAuthor::where('author_id', $id)->get()->pluck('team_group_id');

        return view('admin.author.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|string|max:255|unique:authors,name,'.$id,
            'designation' => 'required|string|max:255',
            'meet_url' => 'nullable|url',
            'linkedin_url' => 'required|url',
            'life_biography' => 'nullable|string',
            'industry_expertise.*.expertise' => 'required|string',
            'practice_focus.*.focus' => 'required|string',
            'education.*.education' => 'required|string',
            'professional_affiliations.*.title' => 'required|string',
            'professional_affiliations.*.subtitle' => 'required|string',
            'author_image' => 'nullable|file|image',
        ]);

        $author = Author::findOrFail($id);
        $author->name = $request->name;
        $author->slug = Utils::slug($request->name);
        $author->designation = $request->designation;
        $author->meet_url = $request->meet_url;
        $author->linkedin_url = $request->linkedin_url;
        $author->popup_profile = $request->popup_profile;
        $author->life_biography = $request->life_biography;
        $author->industry_expertise = $request->industry_expertise ? json_encode(array_values($request->industry_expertise)) : null;
        $author->practice_focus = $request->practice_focus ? json_encode(array_values($request->practice_focus)) : null;
        $author->education = $request->education ? json_encode(array_values($request->education)) : null;
        $author->professional_affiliations = $request->professional_affiliations ? json_encode(array_values($request->professional_affiliations)) : null;
        $author->save();

        if ($request->hasFile('author_image')) {
            $path = $request->file('author_image')->store('uploads/authors/author-'.$author->id);
            $author->author_image = $path;
            $author->save();
        }

        if($request['publication_images']) 
        {
            foreach ($request->file('publication_images') as $key => $image) 
            {
                $imagePath = $image->store('uploads/authors/author-'.$author->id.'/publications');

                $publicationImg = new AuthorPublicationImage;
                $publicationImg->author_id = $author->id;
                $publicationImg->image_path = $imagePath;
                $publicationImg->image_link = $request['publication_link'][$key];
                $publicationImg->sequence = $key;
                $publicationImg->save();
            }
        }
        $this->authorGroups($author->id, $request['groups']);
        $request->session()->flash('success', 'Author updated successfully!');
        
        $response['status'] = 200;
        $response['message'] = "Author updated successfully!";
        return response()->json($response);
    }

    public function updateStatus(Request $request, string $id)
    {
        Utils::hasPermission('publish');

        $request->validate([
            'active' => 'required|boolean',
        ]);

        $author = Author::findOrFail($id);
        $author->active = (int) $request->active;
        $author->save();

        return response()->json([
            'status' => 200,
            'message' => $author->active
                ? 'Author is now visible on the website.'
                : 'Author has been hidden from the website.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Utils::hasPermission('delete');

        $author = Author::findOrFail($id);

        $publicationImages = AuthorPublicationImage::where('author_id', $author->id)->get();

        foreach ($publicationImages as $image) {
            if ($image->image_path && Storage::exists($image->image_path)) {
                Storage::delete($image->image_path);
            }
        }

        if ($author->author_image && Storage::exists($author->author_image)) {
            Storage::delete($author->author_image);
        }

        AuthorPublicationImage::where('author_id', $author->id)->delete();
        TeamGroupAuthor::where('author_id', $author->id)->delete();
        $author->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Author deleted successfully',
        ]);
    }

    public function updatePublicationImgSequence(Request $request)
    {
        Utils::hasPermission('edit');

        $links = $request['publication_link'];
        $i = 0;
        foreach($links as $id => $link)
        {
            $publicationImg = AuthorPublicationImage::find($id);
            $publicationImg->image_link = $link;
            $publicationImg->sequence = $i;
            $publicationImg->save();
            $i++;
        }

        $response['status'] = 200;
        $response['message'] = 'Image updated successfully';
        return response()->json($response);
    }

    public function destroyAuthorPublicationImage($id)
    {
        Utils::hasPermission('edit');

        $image = AuthorPublicationImage::findOrFail($id);
        if ( Storage::exists($image['image_path']) ) {
            Storage::delete($image['image_path']);
        }

        AuthorPublicationImage::destroy($id);

        $response['status'] = 200;
        $response['message'] = 'Image deleted successfully';
        return response()->json($response);
    }

    protected function authorGroups($authorId, $groupIds)
    {
        // TeamGroupAuthor::where('author_id', $authorId)->delete();
        
        foreach($groupIds as $groupId)
        {
            $exists = TeamGroupAuthor::where('author_id', $authorId)
                ->where('team_group_id', $groupId)
                ->exists();
                
            if( !$exists )
            {
                $authorGroup = new TeamGroupAuthor;
                $authorGroup->author_id = $authorId;
                $authorGroup->team_group_id = $groupId;
                $authorGroup->save();
            }
        }
    }
}
