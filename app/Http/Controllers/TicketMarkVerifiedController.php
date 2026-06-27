<?php

namespace App\Http\Controllers;

use App\Support\UnipalmHttp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketMarkVerifiedController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_ticket' => ['required', 'integer', 'min:1'],
        ]);

        $idTicket = (int) $validated['id_ticket'];
        $url = UnipalmHttp::markTicketVerifiedUrl($idTicket);
        $user = $request->user();
        $nom = trim((string) ($user->nom ?? ''));
        $prenoms = trim((string) ($user->prenoms ?? ''));
        $verifiePar = trim($user->full_name ?: ($user->login ?? ''));

        try {
            $response = UnipalmHttp::client()->asJson()->post($url, [
                'verifie_par' => $verifiePar !== '' ? $verifiePar : null,
                'verifie_par_nom' => $nom !== '' ? $nom : null,
                'verifie_par_prenoms' => $prenoms !== '' ? $prenoms : null,
            ]);

            if ($response->status() === 404) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Ticket introuvable dans la base générale.',
                ], 404);
            }

            if (! $response->successful()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Impossible de marquer le ticket comme vérifié (HTTP '.$response->status().').',
                ], 502);
            }

            $data = $response->json();

            return response()->json([
                'ok' => (bool) ($data['ok'] ?? true),
                'message' => $data['message'] ?? 'Ticket vérifié.',
                'ticket' => $data['ticket'] ?? null,
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'message' => 'Erreur réseau lors de la vérification.',
            ], 503);
        }
    }
}
