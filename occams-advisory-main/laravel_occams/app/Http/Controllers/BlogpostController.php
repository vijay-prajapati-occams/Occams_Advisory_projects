<?php

namespace App\Http\Controllers;

use App\Models\Blogposts;
use App\Models\BlogpostCategory;
use Illuminate\Http\Request;
use App\Models\BlogPostView;
use App\Models\BlogPostLike;


class BlogpostController extends Controller
{
    public function index(BlogpostCategory $category)
    {
        $categories = BlogpostCategory::all();
        $slug = $category->slug;
        $posts = $category->posts()->where('active', 1)->orderBy('id', 'desc')->take(6)->get();

        return view('web.blog.blog-list', compact('categories', 'posts', 'slug'));
    }



    public function blogs(Request $request)
    {
        $categories = BlogpostCategory::all();
        $slug = 'blogs';
        $category = BlogpostCategory::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()->where('active', 1)->orderBy('id', 'desc')->take(6)->get();

        return view('web.blog.blog-list', compact('categories', 'posts', 'slug'));
    }
    public function pressreleases(Request $request)
    {
        $categories = BlogpostCategory::all();
        $slug = 'press-releases';
        $category = BlogpostCategory::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()->where('active', 1)->orderBy('id', 'desc')->take(6)->get();

        return view('web.blog.blog-list', compact('categories', 'posts', 'slug'));
    }
    public function mediamentions(Request $request)
    {
        $categories = BlogpostCategory::all();
        $slug = 'media-mentions';
        $category = BlogpostCategory::where('slug', $slug)->firstOrFail();
        $posts = $category->posts()->where('active', 1)->orderBy('id', 'desc')->take(6)->get();

        return view('web.blog.blog-list', compact('categories', 'posts', 'slug'));
    }

    // Fetch blog posts via AJAX based on filters
    public function fetchPosts(Request $request)
    {
        $query = BlogPosts::query();

        // Apply category filter
        if ($request->has('category') && $request->category != '') {
            $query->where('blogpost_category_id', $request->category);
        }

        // Apply search filter
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        // Fetch latest posts
        $posts = $query->orderBy('id', 'desc')->where('active', 1)->take(6)->get();

        if ($request->has('search') && $request->search != '') {
            $latestBlogs = $posts;
            return response()->json([
                'posts' => view('web.blog.post-title', compact('latestBlogs'))->render()
            ]);
        } else {
            return response()->json([
                'posts' => view('web.blog.post-list', compact('posts'))->render()
            ]);
        }
    }
    public function fetchPostsWithThumb(Request $request)
    {
        $query = BlogPosts::query();

        // If filtering by slug
        if ($request->has('category_slug') && $request->category_slug != '') {
            $category = BlogpostCategory::where('slug', $request->category_slug)->first();
            if ($category) {
                $query->where('blogpost_category_id', $category->id);
            }
        }

        if ($request->has('category') && is_numeric($request->category)) {
            $query->where('blogpost_category_id', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->where('active', 1)->latest()->take(6)->get();

        return response()->json([
            'posts' => view('web.blog.post-list-thumb', compact('posts'))->render()
        ]);
    }


    public function v1Index(Request $request)
    {
        session(['podcast_count' => []]);
        $result = PodcastService::getPodcasts($request->all());
        $data['podcasts'] = $result['podcasts'];
        $data['request'] = $request->all();
        $data['podcastCategories'] = PodcastCategory::where('active', 1)->get();

        return view('web.v1.podcast-list', $data);
    }

    public function show(Request $request, BlogPosts $post)
    {
        $ip = $request->ip();

        $alreadyViewed = BlogPostView::where('blog_post_id', $post->id)
            ->where('ip_address', $ip)
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if (!$alreadyViewed) {
            BlogPostView::create([
                'blog_post_id' => $post->id,
                'ip_address' => $ip,
            ]);

            $post->increment('play_count');
        }




        // ✅ Random similar blogs from same category (excluding current post)
        $similarBlogs = BlogPosts::where('blogpost_category_id', $post->blogpost_category_id)
            ->where('id', '!=', $post->id)
            ->where('active', 1)
            ->inRandomOrder()
            ->take(3)
            ->get();

        // ✅ Latest blogs (excluding current)
        $latestBlogs = BlogPosts::where('id', '!=', $post->id)
            ->where('active', 1)
            ->latest()
            ->paginate(5);

        // ✅ Year list for archive buttons
        $years = BlogPosts::selectRaw('YEAR(blogpost_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        // ✅ Category slug for archive filtering (used in JS)
        $slug = $post->category->slug;

        return view('web.blog.blog-details', compact('post', 'similarBlogs', 'latestBlogs', 'years', 'slug'));
    }
    public function like(Request $request, $id)
    {
        $post = BlogPosts::findOrFail($id);
        $ip = $request->ip();

        $like = BlogPostLike::where('blog_post_id', $post->id)
            ->where('ip_address', $ip)
            ->first();

        if ($like) {
            $like->delete(); // Unlike
        } else {
            BlogPostLike::create([
                'blog_post_id' => $post->id,
                'ip_address' => $ip,
            ]);
        }

        $likeCount = $post->likes()->count();

        return response()->json([
            'status' => 'success',
            'likes' => $likeCount
        ]);
        foreach ($posts as $post) {
            $post->is_liked = $post->likes->contains('ip_address', Request::ip());
        }
    }



    public function archive(Request $request)
    {
        // Apply year filter
        $posts = '';
        $years = BlogPosts::selectRaw('YEAR(blogpost_date) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        if ($request->has('year') && $request->year != '') {
            $posts = BlogPosts::whereYear('created_at', $request->year)->orderBy('id', 'desc')->paginate(9); // Load latest posts by default
        }

        $latestBlogs = BlogPosts::where('id', '!=', $post->id)->where('active', 1)->latest()->paginate(5); // Load latest posts by default

        return view('web.blog.blog-archive', compact('posts', 'years', 'latestBlogs'));
    }

    public function fetchPostsYear($categorySlug, Request $request)
    {
        $category = BlogpostCategory::where('slug', $categorySlug)->firstOrFail();
        $slug = $category->slug;
        $query = $category->posts();
        $year = $request->input('year');
        $month = $request->input('month');

        if (!empty($year)) {
            $query->whereYear('created_at', $year);
        }

        if (!empty($month)) {
            $query->whereMonth('created_at', (int) $month);
        }

        $posts = $query->orderBY('id', 'desc')->take(6)->get();

        return response()->json([
            'status' => 200,
            'posts' => view('web.blog.post-list', [
                'posts' => $posts,
                'isArchive' => true // ✅ ADD THIS
            ])->render(),
        ]);
    }


    public function fetchByYear(BlogpostCategory $category, Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');

        $query = $category->posts()->where('active', 1);

        if (!empty($year)) {
            $query->whereYear('created_at', $year);
        }

        if (!empty($month)) {
            $query->whereMonth('created_at', (int) $month);
        }

        $posts = $query->orderBy('id', 'desc')->take(6)->get();

        // $posts = $category->posts()
        //     ->whereYear('created_at', $year)
        //     ->take(6)
        //     ->where('active', 1)
        //     ->get();

        return response()->json([
            'status' => 200,
            'posts' => view('web.blog.post-list', [
                'posts' => $posts,
                'isArchive' => true // ✅ ADD THIS
            ])->render(),
        ]);
    }


    // Lazy loading more data via AJAX
    public function loadMore(BlogpostCategory $category, Request $request)
    {
        $offset = (int) $request->input('offset', 0);
        $limit = 6;
        $slug = $category->slug;

        $posts = BlogPosts::where('blogpost_category_id', $category->id)
            ->where('active', 1)
            ->orderBy('id', 'desc')
            ->skip($offset)
            ->take($limit)
            ->get();
        $remaining = BlogPosts::where('blogpost_category_id', $category->id)
            ->where('active', 1)
            ->count() - ($offset + $posts->count());


        return response()->json([
            'posts' => view('web.blog.post-list', compact('posts', 'slug'))->render(),
            'offset' => $offset + $posts->count(),
            'hasMore' => $remaining > 0
        ]);
    }



    public function fetchPostsYearLoadmore($categorySlug, Request $request)
    {
        $category = BlogpostCategory::where('slug', $categorySlug)->firstOrFail();
        $slug = $category->slug;
        $offset = (int) $request->input('offset', 0);
        $limit = 6;

        $query = $category->posts()->where('active', 1);

        if ($request->has('year') && $request->year != '') {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('created_at', $request->month);
        }

        $total = $query->count();

        $posts = $query->orderBy('id', 'desc')
            ->skip($offset)
            ->take($limit)
            ->get();

        return response()->json([
            'posts' => view('web.blog.post-list', [
                'posts' => $posts,
                'slug' => $slug,
                'isArchive' => true, // ✅ ADD THIS LINE
            ])->render(),
            'offset' => $offset + $posts->count(),
            'hasMore' => ($offset + $posts->count()) < $total,
        ]);
    }


}


