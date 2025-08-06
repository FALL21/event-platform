<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessEvent;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    /**
     * Store a newly created event.
     */
    public function store(Request $request): Response
    {
        // Validation des données
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'payload' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Créer l'événement
        $event = Event::create([
            'type' => $request->type,
            'payload' => $request->payload,
            'event_timestamp' => now(),
        ]);

        // Dispatcher le job pour traitement asynchrone
        ProcessEvent::dispatch($event);

        // Retourner une réponse 202 Accepted
        return response([
            'message' => 'Event received and queued for processing',
            'event_id' => $event->id,
        ], 202);
    }
}
