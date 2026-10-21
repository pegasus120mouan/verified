<?php

namespace App\Http\Controllers;

use App\Services\PegasusMesTicketsLookup;
use App\Services\TicketFieldMatcher;
use App\Services\TicketIntrouvableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketVerifyController extends Controller
{
    /**
     * Vérifie qu'un numéro de ticket existe et que le chargé de mission, le véhicule,
     * la date et le poids saisis correspondent au ticket.
     */
    public function __invoke(
        Request $request,
        TicketIntrouvableService $introuvables,
        PegasusMesTicketsLookup $lookup,
        TicketFieldMatcher $matcher,
    ): JsonResponse {
        $validated = $request->validate([
            'numero' => ['required', 'string', 'min:2', 'max:190'],
            'id_usine' => ['nullable', 'integer', 'min:1'],
            'id_agent' => ['required', 'integer', 'min:1'],
            'vehicule_id' => ['required', 'integer', 'min:1'],
            'date_ticket' => ['required', 'date_format:Y-m-d'],
            'poids' => ['required', 'numeric', 'min:0', 'max:1000000'],
        ], [
            'id_agent.required' => 'Sélectionnez le chargé de mission.',
            'vehicule_id.required' => 'Sélectionnez le véhicule.',
            'date_ticket.required' => 'Sélectionnez la date du ticket.',
            'date_ticket.date_format' => 'La date du ticket est invalide.',
            'poids.required' => 'Saisissez le poids.',
            'poids.numeric' => 'Le poids doit être un nombre.',
        ]);

        $idUsine = isset($validated['id_usine']) ? (int) $validated['id_usine'] : null;
        $numeroSaisi = trim($validated['numero']);

        $result = $lookup->findTicket($numeroSaisi, $idUsine);

        if ($result['status'] === 'api_error') {
            return response()->json([
                'valid' => false,
                'reason' => 'api_error',
                'message' => $result['message'] ?? 'Service tickets indisponible.',
            ], 503);
        }

        if ($result['status'] === 'wrong_usine') {
            return response()->json([
                'valid' => false,
                'reason' => 'wrong_usine',
                'can_report' => true,
                'message' => 'Ticket trouvé mais il n’appartient pas à cette usine.',
            ]);
        }

        if ($result['status'] === 'found') {
            $ticket = $result['ticket'];
            $introuvables->removeIfExists($numeroSaisi);

            $mismatchKeys = $matcher->mismatchKeys($ticket, [
                'id_agent' => (int) $validated['id_agent'],
                'vehicule_id' => (int) $validated['vehicule_id'],
                'date_ticket' => $validated['date_ticket'],
                'poids' => $validated['poids'],
            ]);

            if ($mismatchKeys !== []) {
                return response()->json([
                    'valid' => false,
                    'reason' => 'mismatch',
                    'can_report' => true,
                    'fields' => $mismatchKeys,
                    'message' => $matcher->message($mismatchKeys),
                ]);
            }

            if (! empty($ticket['non_conforme'])) {
                $motif = trim((string) ($ticket['motif_non_conforme'] ?? ''));

                return response()->json([
                    'valid' => false,
                    'reason' => 'non_conforme',
                    'ticket' => $ticket,
                    'message' => 'Ce ticket a été rejeté : les informations ne sont pas conformes.'
                        .($motif !== '' ? ' Motif : '.$motif.'.' : '')
                        .' Vous pouvez le revérifier pour le rendre conforme.',
                ]);
            }

            if (! empty($ticket['verification'])) {
                return response()->json([
                    'valid' => false,
                    'reason' => 'already_verified',
                    'message' => 'Ce ticket a déjà été vérifié.',
                ]);
            }

            return response()->json([
                'valid' => true,
                'ticket' => $ticket,
            ]);
        }

        if ($introuvables->existsInDatabase($numeroSaisi)) {
            return response()->json([
                'valid' => false,
                'reason' => 'already_reported_introuvable',
                'message' => $introuvables->messageForExisting($numeroSaisi),
            ]);
        }

        return response()->json([
            'valid' => false,
            'reason' => 'not_found',
            'can_report' => true,
            'message' => 'Ticket introuvable dans la base générale.',
        ]);
    }
}
