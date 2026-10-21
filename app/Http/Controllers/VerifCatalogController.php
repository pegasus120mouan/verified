<?php

namespace App\Http\Controllers;

use App\Support\UnipalmHttp;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class VerifCatalogController extends Controller
{
    public function agents(): JsonResponse
    {
        return $this->catalog('verif_catalog_agents_v1', UnipalmHttp::agentsUrl(), 'agents', 'Impossible de charger les chargés de mission.');
    }

    public function vehicules(): JsonResponse
    {
        return $this->catalog('verif_catalog_vehicules_v1', UnipalmHttp::vehiculesUrl(), 'vehicules', 'Impossible de charger les véhicules.');
    }

    private function catalog(string $cacheKey, string $url, string $listKey, string $error): JsonResponse
    {
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return response()->json([$listKey => $cached]);
        }

        try {
            $response = UnipalmHttp::client()->get($url);
        } catch (\Throwable) {
            return response()->json(['message' => $error], 503);
        }

        if (! $response->successful()) {
            return response()->json(['message' => $error], 503);
        }

        $items = $response->json($listKey);
        if (! is_array($items)) {
            return response()->json(['message' => $error], 503);
        }

        Cache::put($cacheKey, $items, 600);

        return response()->json([$listKey => $items]);
    }
}
