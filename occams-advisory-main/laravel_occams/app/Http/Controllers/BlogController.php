<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        return view('web.blog.blog-list');
    }

    public function show($slug)
    {
        return view('web.blog.blog-form');
    }
}
