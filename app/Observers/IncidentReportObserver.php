<?php

namespace App\Observers;

use App\Models\IncidentReport;
use App\Jobs\AnalyzeIncidentReport;

class IncidentReportObserver
{
    public function created(IncidentReport $report): void
    {
        // Queue AI analysis for every new report
        dispatch(new AnalyzeIncidentReport($report->id))->onQueue('ai');
    }
}