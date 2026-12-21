<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utils;
use App\Http\Controllers\Controller;
use App\Models\CaseStudyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CaseStudyCategoryController extends Controller
{
    public function index()
    {
        $categories = CaseStudyCategory::all();
        return view('admin.case-study-category.index', compact('categories'));
    }

    public function create()
    {
        Utils::hasPermission('create');
        return view('admin.case-study-category.create');
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|unique:case_study_categories,name',
            'sequence' => 'required|integer',
            'active' => 'boolean',
        ]);

        $data = $request->only(['name', 'sequence', 'active']);
        $data['slug'] = Str::slug($request->name, '-');

        CaseStudyCategory::create($data);
        $request->session()->flash('success', 'Case study category added successfully!');

        return response()->json([
            'status' => 200,
            'message' => 'Case study category added successfully!',
        ]);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $category = CaseStudyCategory::findOrFail($id);
        return view('admin.case-study-category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|unique:case_study_categories,name,' . $id,
            'sequence' => 'required|integer',
            'active' => 'required|boolean',
        ]);

        $category = CaseStudyCategory::findOrFail($id);
        $data = $request->only(['name', 'sequence', 'active']);
        $data['slug'] = Str::slug($request->name, '-');
        $category->update($data);

        $request->session()->flash('success', 'Case study category updated successfully!');

        return response()->json([
            'status' => 200,
            'message' => 'Case study category updated successfully!',
        ]);
    }

    public function destroy(CaseStudyCategory $caseStudyCategory)
    {
        $caseStudyCategory->delete();
        return redirect()->route('admin.case-study-categories.index')->with('success', 'Case study category deleted successfully.');
    }
}
