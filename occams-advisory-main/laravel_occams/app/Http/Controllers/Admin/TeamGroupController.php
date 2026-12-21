<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamGroup;
use Illuminate\Http\Request;
use App\Models\TeamGroupAuthor;
use App\Helpers\Utils;

class TeamGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['groups'] = TeamGroup::orderBy('sequence','desc')->get();
        return view('admin.team_group.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Utils::hasPermission('create');

        return view('admin.team_group.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:team_groups',
            'view_file' => 'required|string|max:255',
            'sequence' => 'required|integer',
            'active' => 'required|boolean',
        ]);

        $teamGroup = new TeamGroup;
        $teamGroup->name = $request['name'];
        $teamGroup->slug = $request['slug'];
        $teamGroup->view_file = $request['view_file'];
        $teamGroup->sequence = $request['sequence'];
        $teamGroup->active = $request['active'];
        $teamGroup->save();

        $request->session()->flash('success', 'Team group added successfully!');

        $response['status'] = 200;
        $response['message'] = "Team group added successfully!";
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

        $data['group'] = TeamGroup::findOrFail($id);
        $data['group_authors'] = TeamGroupAuthor::join('authors','authors.id','=','team_group_authors.author_id')
            ->where('team_group_id', $id)
            ->orderBy('sequence', 'asc')
            ->select(['team_group_authors.*','authors.name'])
            ->get();
        return view('admin.team_group.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:team_groups,slug,'.$id,
            'view_file' => 'required|string|max:255',
            'sequence' => 'required|integer',
            'active' => 'required|boolean',
        ]);

        $teamGroup = TeamGroup::findOrFail($id);
        $teamGroup->name = $request['name'];
        $teamGroup->slug = $request['slug'];
        $teamGroup->view_file = $request['view_file'];
        $teamGroup->sequence = $request['sequence'];
        $teamGroup->active = $request['active'];
        $teamGroup->save();

        $request->session()->flash('success', 'Team group updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Team group updated successfully!";
        return response()->json($response);
    }

    public function updateAuthors(Request $request)
    {
        Utils::hasPermission('edit');

        foreach($request['group_author_id'] as $key => $id)
        {
            $groupAuthor = TeamGroupAuthor::find($id);
            $groupAuthor->sequence = $key + 1;
            $groupAuthor->save();
        }

        return back()->with('success', 'Authors updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
