<?php

namespace App\Http\Controllers;

use App\Models\TicketIntrouvable;
use App\Support\UnipalmHttp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketConformController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_ticket' => ['required', 'integer', 'min:1'],
            'numero_ticket' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $nom = trim((string) ($user->nom ?? ''));
        $prenoms = trim((string) ($user->prenoms ?? ''));
        $verifiePar = trim($user->full_name ?: ($user->login ?? ''));

        try {
            $response = UnipalmHttp::client()->asJson()->post(
                UnipalmHttp::conformTicketUrl((int) $validated['id_ticket']),
                [
                    'verifie_par' => $verifiePar !== '' ? $verifiePar : null,
                    'verifie_par_nom' => $nom !== '' ? $nom : null,
                    'verifie_par_prenoms' => $prenoms !== '' ? $prenoms : null,
                ],
            );

            if ($response->status() === 404) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Ticket introuvable dans la base générale.',
                ], 404);
            }

            if (! $response->successful()) {
                return response()->json([
                    'ok' => false,
                    'message' => $response->json('message') ?: 'Impossible de rendre le ticket conforme.',
                ], $response->status() >= 400 && $response->status() < 500 ? $response->status() : 502);
            }

            $numero = trim((string) ($validated['numero_ticket'] ?? ''));
            if ($numero !== '') {
                TicketIntrouvable::findByNumero($numero)?->delete();
            }

            $data = $response->json();

            return response()->json([
                'ok' => true,
                'message' => $data['message'] ?? 'Ticket revérifié et rendu conforme.',
                'ticket' => $data['ticket'] ?? null,
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'message' => 'Erreur réseau lors de la remise en conformité.',
            ], 503);
        }
    }
}
