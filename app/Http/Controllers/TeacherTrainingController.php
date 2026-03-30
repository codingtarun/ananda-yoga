<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TeacherTrainingProgram;
use Illuminate\View\View;

class TeacherTrainingController extends Controller
{
    public function index(): View
    {
        $programs = TeacherTrainingProgram::with('leadInstructor')
            ->where('is_published', true)
            ->orderBy('start_date')
            ->get();

        return view('teacher-training.index', compact('programs'));
    }

    public function show(string $slug): View
    {
        $program = TeacherTrainingProgram::with('leadInstructor')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('teacher-training.show', compact('program'));
    }
}
