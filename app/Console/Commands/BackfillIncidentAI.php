<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\IncidentReport;
use App\Jobs\AnalyzeIncidentReport;

class BackfillIncidentAI extends Command
{
    protected $signature = 'ai:backfill-incidents {--only-missing}';
    protected $description = 'Queue AI analysis for incident_reports';

    public function handle(): int
    {
        $q = IncidentReport::query();

        if ($this->option('only-missing')) {
            $q->where(function ($qq) {
                $qq->whereNull('ai_category')
                   ->orWhereNull('ai_severity')
                   ->orWhereNull('ai_sentiment');
            });
        }

        $total = 0;
        $q->orderBy('id')
          ->chunkById(100, function ($batch) use (&$total) {
              foreach ($batch as $r) {
                  dispatch(new AnalyzeIncidentReport($r->id))->onQueue('ai');
                  $total++;
              }
          });

        $this->info("Queued {$total} incidents for AI analysis.");
        return self::SUCCESS;
    }
}