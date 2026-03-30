<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Video::with(['instructor', 'category'])
            ->where('is_published', true);

        if ($category = $request->query('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $category));
        }

        if ($level = $request->query('level')) {
            $query->where('level', $level);
        }

        if ($style = $request->query('style')) {
            $query->where('style', $style);
        }

        $videos = $query->orderByDesc('published_at')->paginate(12)->withQueryString();
        $categories = VideoCategory::withCount(['videos' => fn($q) => $q->where('is_published', true)])->get();

        return view('videos.index', compact('videos', 'categories'));
    }

    public function show(string $slug): View
    {
        $video = Video::with(['instructor', 'category'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $video->increment('views_count');

        $related = Video::with(['instructor', 'category'])
            ->where('id', '!=', $video->id)
            ->where('is_published', true)
            ->where(fn($q) => $q->where('video_category_id', $video->video_category_id)
                ->orWhere('level', $video->level))
            ->limit(4)
            ->get();

        return view('videos.show', compact('video', 'related'));
    }
}
