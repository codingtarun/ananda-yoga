<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function __invoke(): View
    {
        $plans = MembershipPlan::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('pricing', compact('plans'));
    }
}
