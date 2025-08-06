<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\AnalyticsSummary;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:cleanup {--days=30 : Number of days to keep events}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old events and pre-calculate complex statistics';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Starting cleanup of events older than {$days} days...");

        // Supprimer les anciens événements
        $deletedCount = Event::where('created_at', '<', $cutoffDate)->delete();
        $this->info("Deleted {$deletedCount} old events.");

        // Pré-calculer des statistiques plus complexes
        $this->info('Pre-calculating complex statistics...');

        // Calculer les statistiques par type d'événement pour les 7 derniers jours
        $stats = Event::select('type', DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('type')
            ->get();

        foreach ($stats as $stat) {
            $this->info("Type: {$stat->type}, Count: {$stat->count}");
        }

        // Mettre à jour les AnalyticsSummary avec des données agrégées
        $this->updateAnalyticsSummary();

        $this->info('Cleanup completed successfully!');
    }

    private function updateAnalyticsSummary()
    {
        // Calculer les statistiques pour aujourd'hui
        $today = now()->toDateString();

        $eventTypes = Event::whereDate('created_at', $today)
            ->select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        foreach ($eventTypes as $eventType) {
            AnalyticsSummary::updateOrCreate(
                [
                    'event_type' => $eventType->type,
                    'date' => $today,
                ],
                [
                    'daily_count' => $eventType->count,
                ]
            );
        }

        $this->info('Analytics summary updated for today.');
    }
}
