<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\AuthorPublicationImage;
use App\Models\TeamGroup;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $data['authors'] = Author::where('active', 1)->get();

        return view('web.v1.our-team', $data);
    }

    public function show(Request $request, $slug)
    {
        $author = Author::where('slug', $slug)
            ->where('active', 1)
            ->firstOrFail();

        $data['expertiseArr'] = json_decode($author['industry_expertise'],1);
        $data['focusArr'] = json_decode($author['practice_focus'],1);
        $data['educationArr'] = json_decode($author['education'],1);
        $data['affiliationArr'] = json_decode($author['professional_affiliations'],1);
        $data['author'] = $author;
        $data['publicationImages'] = AuthorPublicationImage::where('author_id', $author['id'])->orderBy('sequence','asc')->get();

        $data['similarProfiles'] = Author::where('id','!=', $author['id'])
            ->where('active', 1)
            ->inRandomOrder()
            ->limit(3)
            ->get();
        return view('web.v1.author-details', $data);
    }

    public function showTeamGroup($teamGroupSlug)
    {
        $teamGroup = TeamGroup::where('active', 1)->where('slug', $teamGroupSlug)->firstOrFail();

        $data['authors'] = Author::join('team_group_authors', 'team_group_authors.author_id','=','authors.id')
            ->where('team_group_id', $teamGroup['id'])
            ->where('authors.active', 1)
            ->select(['authors.*'])
            ->orderBy('team_group_authors.sequence','asc')
            ->get();

        return view('web.teams.'.$teamGroup['view_file'], $data);
    }
}
