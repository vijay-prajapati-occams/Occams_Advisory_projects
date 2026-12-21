<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Site\SiteRenderer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PackageController extends Controller
{
    public function index(Request $request, SiteRenderer $renderer): Response
    {
        return $renderer->packages($request);
    }

    public function show(Request $request, SiteRenderer $renderer, string $slug): Response
    {
        return $renderer->package($request, $slug);
    }
}
