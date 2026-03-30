<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Retreat;
use Illuminate\View\View;

class RetreatController extends Controller
{
    public function index(): View
    {
        $retreats = Retreat::where('is_published', true)
            ->orderBy('start_date')
            ->get();

        return view('retreats.index', compact('retreats'));
    }

    public function show(string $slug): View
    {
        $retreat = Retreat::where('slug', $slug)->where('is_published', true)->firstOrFail();
        return view('retreats.show', compact('retreat'));
    }
}
