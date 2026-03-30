<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BlogPost;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_students'  => User::students()->count(),
            'active_members'  => \App\Models\Membership::where('status', 'active')->count(),
            'bookings_today'  => Booking::whereDate('created_at', today())->count(),
            'revenue_month'   => Payment::where('status', 'paid')
                                         ->whereMonth('paid_at', now()->month)
                                         ->sum('amount'),
        ];

        $recentBookings = Booking::with(['user', 'classInstance.classType'])
            ->latest()
            ->limit(10)
            ->get();

        $recentUsers = User::students()->latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'recentUsers'));
    }

    public function users(): View
    {
        $users = User::students()
            ->with('activeMembership.plan')
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function bookings(): View
    {
        $bookings = Booking::with(['user', 'classInstance.classType', 'classInstance.instructor'])
            ->latest()
            ->paginate(20);

        return view('admin.bookings', compact('bookings'));
    }

    public function blog(): View
    {
        $posts = BlogPost::with(['author', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.blog', compact('posts'));
    }
}
