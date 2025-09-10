<?php

namespace App\Jobs;

use App\Models\IncidentReport;
use App\Services\AiNlpService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class AnalyzeIncidentReport implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $reportId) {}

    public function handle(AiNlpService $ai): void
    {
        $r = IncidentReport::find($this->reportId);
        if (!$r || empty($r->description)) return;

        $result = $ai->analyze(
            $r->description,
            $r->location,
            optional($r->incident_time)?->toDateTimeString()
        );

        // Model has casts so we can pass array for ai_keywords directly
        $r->update([
            'ai_category'  => $result['category'],
            'ai_severity'  => $result['severity'],
            'ai_sentiment' => $result['sentiment'],
            'ai_keywords'  => $result['keywords'],
        ]);
    }
}