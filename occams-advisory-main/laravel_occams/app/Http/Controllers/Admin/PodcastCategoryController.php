<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PodcastCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Helpers\Utils;

class PodcastCategoryController extends Controller
{
    public function index()
    {
        $categories = PodcastCategory::all();
        return view('admin.podcast_category.index', compact('categories'));
    }

    public function create()
    {
        Utils::hasPermission('create');

        return view('admin.podcast_category.create');
    }

    public function store(Request $request)
    {
        Utils::hasPermission('create');

        $request->validate([
            'name' => 'required|unique:podcast_categories,name',
            'sequence' => 'required|integer',
            'active' => 'boolean',
        ]);

        $request['slug'] = Str::slug($request['name'], '-');

        PodcastCategory::create($request->all());
        $request->session()->flash('success', 'Category added successfully!');

        $response['status'] = 200;
        $response['message'] = "Category added successfully!";
        return response()->json($response);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $category = PodcastCategory::findOrFail($id);
        return view('admin.podcast_category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required|unique:podcast_categories,name,' . $id,
            'sequence' => 'required|integer',
            'active' => 'required|boolean',
        ]);

        $request['slug'] = Str::slug($request['name'], '-');

        $category = PodcastCategory::findOrFail($id);
        $category->update($request->all());

        $request->session()->flash('success', 'Category updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Category updated successfully!";
        return response()->json($response);
    }

    public function destroy(PodcastCategory $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
