<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ClassInstance;
use App\Models\User;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        $instructors = User::instructors()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('instructors.index', compact('instructors'));
    }

    public function show(string $slug): View
    {
        $instructor = User::instructors()
            ->where('slug', $slug)
            ->firstOrFail();

        $upcomingClasses = ClassInstance::with(['schedule.classType'])
            ->where('instructor_id', $instructor->id)
            ->where('date', '>=', today()->format('Y-m-d'))
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(8)
            ->get();

        return view('instructors.show', compact('instructor', 'upcomingClasses'));
    }
}
