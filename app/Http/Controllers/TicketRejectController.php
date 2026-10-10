<?php

namespace App\Http\Controllers;

use App\Models\TicketIntrouvable;
use App\Models\User;
use App\Support\UnipalmHttp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketRejectController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_ticket' => ['required', 'integer', 'min:1'],
            'numero_ticket' => ['required', 'string', 'max:255'],
            'id_usine' => ['nullable', 'integer', 'min:1'],
            'motif' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $idTicket = (int) $validated['id_ticket'];
        $motif = trim($validated['motif']);
        $user = $request->user();
        $nom = trim((string) ($user->nom ?? ''));
        $prenoms = trim((string) ($user->prenoms ?? ''));
        $verifiePar = trim($user->full_name ?: ($user->login ?? ''));

        try {
            $response = UnipalmHttp::client()->asJson()->post(UnipalmHttp::rejectTicketUrl($idTicket), [
                'motif' => $motif,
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
                $message = $response->json('message') ?: 'Impossible de rejeter le ticket (HTTP '.$response->status().').';

                return response()->json([
                    'ok' => false,
                    'message' => $message,
                ], $response->status() >= 400 && $response->status() < 500 ? $response->status() : 502);
            }

            $data = $response->json();
            $this->recordLocally($validated, $motif, $user);

            return response()->json([
                'ok' => (bool) ($data['ok'] ?? true),
                'message' => $data['message'] ?? 'Ticket marqué non conforme.',
                'ticket' => $data['ticket'] ?? null,
            ]);
        } catch (\Throwable) {
            return response()->json([
                'ok' => false,
                'message' => 'Erreur réseau lors du rejet.',
            ], 503);
        }
    }

    /**
     * @param  array{numero_ticket: string, id_usine?: int|null}  $validated
     */
    private function recordLocally(array $validated, string $motif, User $user): void
    {
        TicketIntrouvable::record(
            $validated['numero_ticket'],
            isset($validated['id_usine']) ? (int) $validated['id_usine'] : null,
            (int) $user->id,
            'non_conforme',
            $motif,
        );
    }
}
