<?php

namespace App\Http\Controllers;

use App\Models\TicketIntrouvable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketReportIntrouvableController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'numero' => ['required', 'string', 'min:2', 'max:190'],
            'id_usine' => ['nullable', 'integer', 'min:1'],
            'raison' => ['required', 'in:not_found,incorrect,wrong_usine'],
            'motif' => ['nullable', 'string', 'max:500'],
        ], [
            'numero.required' => 'Saisissez le numéro du ticket.',
            'raison.in' => 'Ce ticket ne peut pas être mis en introuvable.',
        ]);

        $user = $request->user();
        if ($user === null) {
            return response()->json([
                'ok' => false,
                'message' => 'Session expirée. Reconnectez-vous.',
            ], 401);
        }

        $motif = isset($validated['motif']) ? trim($validated['motif']) : null;
        $created = TicketIntrouvable::record(
            trim($validated['numero']),
            isset($validated['id_usine']) ? (int) $validated['id_usine'] : null,
            (int) $user->id,
            $validated['raison'],
            $motif !== '' ? $motif : null,
        );

        return response()->json([
            'ok' => true,
            'recorded_new' => $created,
            'message' => $created
                ? 'Ticket enregistré dans les introuvables.'
                : 'Ce ticket était déjà dans les introuvables.',
        ]);
    }
}
