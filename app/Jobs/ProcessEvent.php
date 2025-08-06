<?php

namespace App\Jobs;

use App\Models\Event;
use App\Models\AnalyticsSummary;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessEvent implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public $event;

    /**
     * Create a new job instance.
     */
    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Processing event', [
                'event_id' => $this->event->id,
                'event_type' => $this->event->type,
            ]);

            // Mettre à jour ou créer l'AnalyticsSummary pour ce type d'événement et cette date
            $date = $this->event->event_timestamp->toDateString();
            
            AnalyticsSummary::updateOrCreate(
                [
                    'event_type' => $this->event->type,
                    'date' => $date,
                ],
                [
                    'daily_count' => DB::raw('daily_count + 1'),
                ]
            );

            Log::info('Event processed successfully', [
                'event_id' => $this->event->id,
                'event_type' => $this->event->type,
                'date' => $date,
            ]);
        } catch (\Exception $e) {
            Log::error('Error processing event', [
                'event_id' => $this->event->id,
                'error' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }
}
