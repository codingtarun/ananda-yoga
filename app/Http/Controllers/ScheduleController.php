<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ClassInstance;
use App\Models\ClassType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $weekStart = $request->query('week')
            ? Carbon::parse($request->query('week'))->startOfWeek()
            : Carbon::now()->startOfWeek();

        $weekEnd = $weekStart->copy()->endOfWeek();

        $instances = ClassInstance::with(['schedule.classType', 'instructor'])
            ->whereBetween('date', [$weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')])
            ->where('status', '!=', 'cancelled')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date');

        $classTypes = ClassType::where('is_active', true)->orderBy('name')->get();
        $days = collect();
        for ($d = $weekStart->copy(); $d->lte($weekEnd); $d->addDay()) {
            $days->push($d->copy());
        }

        return view('schedule', compact('instances', 'days', 'weekStart', 'weekEnd', 'classTypes'));
    }
}
