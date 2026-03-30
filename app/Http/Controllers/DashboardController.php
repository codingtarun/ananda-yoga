<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ClassInstance;
use App\Models\Membership;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $upcomingBookings = Booking::with(['classInstance.classType', 'classInstance.instructor'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['confirmed', 'waitlisted'])
            ->whereHas('classInstance', fn($q) => $q->where('start_time', '>=', now()))
            ->orderBy(
                ClassInstance::select('start_time')
                    ->whereColumn('id', 'bookings.class_instance_id')
                    ->limit(1)
            )
            ->limit(5)
            ->get();

        $activeMembership = Membership::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('plan')
            ->first();

        $recentBookings = Booking::with(['classInstance.classType'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        $stats = [
            'total_classes'   => Booking::where('user_id', $user->id)->where('status', 'completed')->count(),
            'this_month'      => Booking::where('user_id', $user->id)->where('status', 'completed')
                                        ->whereMonth('created_at', now()->month)->count(),
            'streak_days'     => $user->streak_days ?? 0,
        ];

        return view('dashboard', compact(
            'user',
            'upcomingBookings',
            'activeMembership',
            'recentBookings',
            'stats'
        ));
    }
}
