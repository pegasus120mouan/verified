<?php

namespace App\Http\Controllers;

use App\Models\TicketIntrouvable;
use App\Services\PegasusMesTicketsLookup;
use App\Services\PegasusReferenceLookup;
use App\Support\UnipalmHttp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketIntrouvableController extends Controller
{
    public function index(Request $request, PegasusReferenceLookup $lookup): View
    {
        $search = trim((string) $request->input('search', ''));
        $usineFilter = trim((string) $request->input('usine', ''));

        $query = TicketIntrouvable::query()
            ->with('utilisateur')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where('numero_ticket', 'like', '%'.$search.'%');
        }

        if ($usineFilter !== '' && ctype_digit($usineFilter)) {
            $query->where('id_usine', (int) $usineFilter);
        }

        $total = (clone $query)->count();
        $tickets = $query->paginate(20)->withQueryString();
        $usineNames = $lookup->usinesById();

        // Statistiques globales des tickets introuvables
        $stats = [
            'total' => TicketIntrouvable::count(),
            'today' => TicketIntrouvable::whereDate('created_at', today())->count(),
            'usines' => TicketIntrouvable::distinct('id_usine')->count('id_usine'),
        ];

        return view('tickets-introuvables.index', [
            'tickets' => $tickets,
            'usineNames' => $usineNames,
            'total' => $total,
            'search' => $search,
            'usineFilter' => $usineFilter,
            'stats' => $stats,
        ]);
    }

    public function reverify(Request $request, int $id, PegasusMesTicketsLookup $lookup): RedirectResponse
    {
        $ticket = TicketIntrouvable::findOrFail($id);
        $numero = $ticket->numero_ticket;
        $idUsine = $ticket->id_usine;

        // Chercher le ticket directement dans l'API
        $result = $lookup->findTicket($numero, $idUsine);

        if ($result['status'] === 'api_error') {
            return redirect()
                ->route('tickets-introuvables.index')
                ->with('flash_error', $result['message'] ?? 'Impossible de contacter l\'API pour vérifier le ticket.');
        }

        if (in_array($result['status'], ['found', 'wrong_usine'], true) && isset($result['ticket'])) {
            $remoteId = (int) ($result['ticket']['id_ticket'] ?? 0);
            if ($remoteId < 1) {
                return redirect()
                    ->back()
                    ->with('flash_error', "Le ticket {$numero} a été retrouvé, mais son identifiant est manquant.");
            }

            $user = $request->user();
            $nom = trim((string) ($user->nom ?? ''));
            $prenoms = trim((string) ($user->prenoms ?? ''));
            $verifiePar = trim($user->full_name ?: ($user->login ?? ''));

            try {
                $response = UnipalmHttp::client()->asJson()->post(UnipalmHttp::conformTicketUrl($remoteId), [
                    'verifie_par' => $verifiePar !== '' ? $verifiePar : null,
                    'verifie_par_nom' => $nom !== '' ? $nom : null,
                    'verifie_par_prenoms' => $prenoms !== '' ? $prenoms : null,
                ]);
            } catch (\Throwable) {
                return redirect()
                    ->back()
                    ->with('flash_error', 'Erreur réseau lors de la remise en conformité.');
            }

            if (! $response->successful()) {
                return redirect()
                    ->back()
                    ->with('flash_error', $response->json('message') ?: 'Impossible de rendre le ticket conforme.');
            }

            $ticket->delete();

            return redirect()
                ->back()
                ->with('flash_success', "Le ticket {$numero} a été revérifié et rendu conforme.");
        }

        // Ticket toujours introuvable, mettre à jour la date de vérification
        $ticket->touch();

        return redirect()
            ->back()
            ->with('flash_warning', "Le ticket {$numero} est toujours introuvable dans la base générale. Il reste dans la liste.");
    }
}
