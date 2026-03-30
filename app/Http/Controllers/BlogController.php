<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogPost::with(['author', 'category'])->published()->latest('published_at');

        if ($category = $request->query('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $category));
        }

        if ($search = $request->query('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = BlogCategory::withCount(['posts' => fn($q) => $q->published()])->get();
        $featuredPost = BlogPost::with(['author', 'category'])->published()->orderByDesc('views_count')->first();

        return view('blog.index', compact('posts', 'categories', 'featuredPost'));
    }

    public function show(string $slug): View
    {
        $post = BlogPost::with(['author', 'category'])->published()->where('slug', $slug)->firstOrFail();
        $post->increment('views_count');

        $related = BlogPost::with(['author', 'category'])
            ->published()
            ->where('id', '!=', $post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'related'));
    }
}
