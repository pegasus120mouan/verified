<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PegasusUsersLookup
{
    /**
     * Récupère la liste des vérificateurs depuis l'API Pegasus.
     *
     * @return array{success: bool, data: list<array<string, mixed>>, meta: array<string, mixed>|null, error: string|null}
     */
    public function fetchUsers(?string $search = null, int $page = 1): array
    {
        $url = config('services.pegasus.users_url', 'https://api.objetombrepegasus.online/api/verif-unipalm/users.php');

        try {
            $params = ['page' => $page];
            if ($search !== null && $search !== '') {
                $params['search'] = $search;
            }

            $response = Http::timeout(30)
                ->acceptJson()
                ->get($url, $params);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'data' => [],
                    'meta' => null,
                    'error' => 'Service indisponible (HTTP ' . $response->status() . ').',
                ];
            }

            $json = $response->json();

            return [
                'success' => $json['success'] ?? false,
                'data' => $json['data'] ?? [],
                'meta' => $json['meta'] ?? null,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'data' => [],
                'meta' => null,
                'error' => 'Erreur lors de la récupération des vérificateurs.',
            ];
        }
    }
}
