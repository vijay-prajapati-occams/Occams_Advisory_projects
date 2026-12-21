<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Site\SiteRenderer;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home(SiteRenderer $renderer): Response
    {
        return $renderer->page('');
    }

    public function show(SiteRenderer $renderer, string $slug): Response
    {
        return $renderer->page($slug);
    }
}
