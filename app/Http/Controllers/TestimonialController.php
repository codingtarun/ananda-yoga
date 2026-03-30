<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __invoke(): View
    {
        $testimonials = Testimonial::where('is_featured', true)
            ->orWhere('is_published', true)
            ->latest()
            ->paginate(12);

        return view('testimonials', compact('testimonials'));
    }
}
