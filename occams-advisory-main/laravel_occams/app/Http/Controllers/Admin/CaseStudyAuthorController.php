<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\CaseStudyAuthor;
use Illuminate\Http\Request;

class CaseStudyAuthorController extends Controller
{
    public function index()
    {
        $authors = CaseStudyAuthor::all();
        return view('admin.case-study-author.index', compact('authors'));
    }

    public function create()
    {
        Utils::hasPermission('create');
        return view('admin.case-study-author.create');
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|unique:case_study_authors,name',
            'status' => 'required',
        ]);

        CaseStudyAuthor::create($request->only(['name', 'status']));

        $request->session()->flash('success', 'Case study author added successfully!');

        return response()->json([
            'status' => 200,
            'message' => 'Case study author added successfully!',
        ]);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $author = CaseStudyAuthor::findOrFail($id);
        return view('admin.case-study-author.edit', compact('author'));
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|unique:case_study_authors,name,' . $id,
            'status' => 'required',
        ]);

        $author = CaseStudyAuthor::findOrFail($id);
        $author->update($request->only(['name', 'status']));

        $request->session()->flash('success', 'Case study author updated successfully!');

        return response()->json([
            'status' => 200,
            'message' => 'Case study author updated successfully!',
        ]);
    }

    public function destroy(CaseStudyAuthor $caseStudyAuthor)
    {
        $caseStudyAuthor->delete();
        return redirect()->route('admin.case-study-authors.index')->with('success', 'Case study author deleted successfully.');
    }
}
