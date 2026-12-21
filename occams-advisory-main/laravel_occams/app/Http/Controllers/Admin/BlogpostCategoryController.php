<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogpostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Helpers\Utils;

class BlogpostCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogpostCategory::all();
        return view('admin.blogpost_category.index', compact('categories'));
    }

    public function create()
    {
        Utils::hasPermission('create');

        return view('admin.blogpost_category.create');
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

        BlogpostCategory::create($request->all());
        $request->session()->flash('success', 'Category added successfully!');

        $response['status'] = 200;
        $response['message'] = "Category added successfully!";
        return response()->json($response);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $category = BlogpostCategory::findOrFail($id);
        return view('admin.blogpost_category.edit', compact('category'));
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

        $category = BlogpostCategory::findOrFail($id);
        $category->update($request->all());

        $request->session()->flash('success', 'Category updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Category updated successfully!";
        return response()->json($response);
    }

    public function destroy(BlogpostCategory $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
