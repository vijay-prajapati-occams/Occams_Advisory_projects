<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogAuthors;
use Illuminate\Http\Request;
use App\Helpers\Utils;

class BlogAuthorsController extends Controller
{
    public function index()
    {
        $authors = BlogAuthors::all();
        return view('admin.blog-author.index', compact('authors'));
    }

    public function create()
    {
        Utils::hasPermission('create');

        return view('admin.blog-author.create');
    }

    public function store(Request $request)
    {
        if (Utils::hasPermission('create')) {
            return abort(403, 'Unauthorized action.');
        }
    
        $request->validate([
            'name' => 'required|unique:blog_authors,name',
            'status' => 'required',
        ]);
    
        $authorData = $request->only(['name', 'status']);
        BlogAuthors::create($authorData);

        $request->session()->flash('success', 'Author added successfully!');
    
        return response()->json([
            'status' => 200,
            'message' => 'Author added successfully!',
        ]);
    }

    public function edit($id)
    {
        Utils::hasPermission('edit');

        $author = BlogAuthors::findOrFail($id);
        return view('admin.blog-author.edit', compact('author'));
    }

    public function update(Request $request, $id)
    {
        Utils::hasPermission('edit');

        $request->validate([
            'name' => 'required',
            'status' => 'required',
        ]);

        // $request['slug'] = Str::slug($request['name'], '-');

        $author = BlogAuthors::findOrFail($id);
        $author->update($request->all());

        $request->session()->flash('success', 'Author updated successfully!');

        $response['status'] = 200;
        $response['message'] = "Author updated successfully!";
        return response()->json($response);
    }

    public function destroy(BlogAuthors $author)
    {
        $author->delete();
        return redirect()->route('authors.index')->with('success', 'Author deleted successfully.');
    }
}
