<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Services\SafetyAlertService;

class DashboardController extends Controller
{
    public function index(SafetyAlertService $alerts)
    {
        // Redirect admins to admin dashboard
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        // Compute last-7-days window in Asia/Dhaka timezone
        $end   = Carbon::now()->timezone('Asia/Dhaka');
        $start = (clone $end)->subDays(7);
        $weekRangeText = $start->format('j M Y').' – '.$end->format('j M Y');

        // Get risky areas from last 7 days
        $areas = $alerts->topRiskyAreas(days: 7, minCount: 2, limit: 10);

        // Render dashboard with alerts
        return view('dashboard', [
            'weeklyAlertAreas'     => $areas,
            'weeklyAlertWeekRange' => $weekRangeText,
        ]);
    }
}