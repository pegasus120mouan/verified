<?php

namespace App\Http\Controllers;

use App\Services\PegasusUsersLookup;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificateurController extends Controller
{
    public function index(Request $request, PegasusUsersLookup $lookup): View
    {
        $search = trim((string) $request->input('search', ''));
        $page = max(1, (int) $request->input('page', 1));

        $result = $lookup->fetchUsers($search !== '' ? $search : null, $page);

        $verificateurs = $result['data'] ?? [];
        $meta = $result['meta'] ?? null;
        $error = $result['error'] ?? null;

        // Statistiques
        $stats = [
            'total' => $meta['total'] ?? count($verificateurs),
            'displayed' => count($verificateurs),
        ];

        return view('verificateurs.index', [
            'verificateurs' => $verificateurs,
            'meta' => $meta,
            'stats' => $stats,
            'search' => $search,
            'error' => $error,
        ]);
    }
}
