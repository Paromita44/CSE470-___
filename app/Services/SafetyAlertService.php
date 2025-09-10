<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SafetyAlertService
{
    /**
     * Returns top risky areas in the last X days.
     * Change table/column names if needed.
     */
    public function topRiskyAreas(int $days = 7, int $minCount = 2, int $limit = 10)
    {
        $since = Carbon::now()->subDays($days);

        return DB::table('incident_reports')      // <— table name
            ->select('location', DB::raw('COUNT(*) AS incident_count')) // <— column name
            ->whereNotNull('location')
            ->where('created_at', '>=', $since)
            ->groupBy('location')
            ->having('incident_count', '>=', $minCount)
            ->orderByDesc('incident_count')
            ->limit($limit)
            ->get();
    }
}
