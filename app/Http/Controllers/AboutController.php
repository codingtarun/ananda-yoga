<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $instructors = User::instructors()->where('is_active', true)->get();
        $testimonials = Testimonial::where('is_featured', true)->limit(3)->get();

        return view('about', compact('instructors', 'testimonials'));
    }
}
