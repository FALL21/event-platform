<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsSummary;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AnalyticsController extends Controller
{
    /**
     * Get analytics summary.
     */
    public function summary(Request $request): JsonResponse
    {
        $query = AnalyticsSummary::query();

        // Filtres optionnels
        if ($request->has('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->has('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        $summaries = $query->orderBy('date', 'desc')
            ->orderBy('event_type')
            ->get();

        return response()->json([
            'data' => $summaries,
            'total_events' => $summaries->sum('daily_count'),
            'unique_event_types' => $summaries->unique('event_type')->count(),
        ]);
    }
}
