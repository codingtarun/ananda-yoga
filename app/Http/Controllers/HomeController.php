<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ClassInstance;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $todayInstances = ClassInstance::with(['schedule.classType', 'instructor'])
            ->whereDate('start_time', today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        $featuredInstructors = User::instructors()
            ->where('is_active', true)
            ->limit(4)
            ->get();

        $testimonials = Testimonial::where('is_featured', true)
            ->orWhere('is_published', true)
            ->latest()
            ->limit(6)
            ->get();

        $latestPosts = BlogPost::with(['author', 'category'])
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $stats = [
            'students'    => 1400,
            'classes'     => 200,
            'instructors' => 8,
            'years'       => 10,
        ];

        return view('home', compact(
            'todayInstances',
            'featuredInstructors',
            'testimonials',
            'latestPosts',
            'stats'
        ));
    }
}
