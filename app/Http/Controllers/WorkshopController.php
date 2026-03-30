<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(): View
    {
        $workshops = Workshop::with('instructor')
            ->where('is_published', true)
            ->orderBy('date')->orderBy('start_time')
            ->get();

        return view('workshops.index', compact('workshops'));
    }

    public function show(string $slug): View
    {
        $workshop = Workshop::with('instructor')->where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('workshops.show', compact('workshop'));
    }
}
