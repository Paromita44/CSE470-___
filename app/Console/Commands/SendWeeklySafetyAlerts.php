<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Mail\WeeklySafetyAlertMail;
use App\Services\SafetyAlertService;

class SendWeeklySafetyAlerts extends Command
{
    protected $signature = 'alerts:weekly';
    protected $description = 'Send weekly safety alert emails to all users';

    public function handle(SafetyAlertService $service): int
    {
        // Asia/Dhaka window text
        $end   = Carbon::now()->timezone('Asia/Dhaka');
        $start = (clone $end)->subDays(7);
        $weekRangeText = $start->format('j M Y').' – '.$end->format('j M Y');

        // One global digest for now (simple + fast)
        $areas = $service->topRiskyAreas(days: 7, minCount: 2, limit: 10);

        $count = 0;
        User::query()
            ->whereNotNull('email')
            ->chunk(200, function ($users) use (&$count, $areas, $weekRangeText) {
                foreach ($users as $user) {
                    Mail::to($user->email)->queue(
                        new WeeklySafetyAlertMail($areas, $weekRangeText, $user->name ?? null)
                    );
                    $count++;
                }
            });

        $this->info("Queued weekly safety alerts for {$count} users.");
        return Command::SUCCESS;
    }
}