<?php

namespace App\Support;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class UnipalmHttp
{
    public static function mesUsinesUrl(): string
    {
        $explicit = config('unipalm.mes_usines_url');

        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        return config('unipalm.base_url').'/api/verif/usines';
    }

    public static function mesTicketsUrl(): string
    {
        $explicit = config('unipalm.mes_tickets_url');

        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        return config('unipalm.base_url').'/api/verif/tickets';
    }

    public static function agentsUrl(): string
    {
        $explicit = config('unipalm.agents_url');

        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        return config('unipalm.base_url').'/api/verif/agents';
    }

    public static function vehiculesUrl(): string
    {
        $explicit = config('unipalm.vehicules_url');

        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        return config('unipalm.base_url').'/api/verif/vehicules';
    }

    public static function markTicketVerifiedUrl(int $idTicket): string
    {
        $explicit = config('unipalm.mes_tickets_url');

        $base = is_string($explicit) && $explicit !== ''
            ? preg_replace('#/mes_tickets\.php$#', '/tickets', rtrim($explicit, '/'))
            : config('unipalm.base_url').'/api/verif/tickets';

        return rtrim($base, '/').'/'.$idTicket.'/verify';
    }

    public static function rejectTicketUrl(int $idTicket): string
    {
        return preg_replace('#/verify$#', '/reject', self::markTicketVerifiedUrl($idTicket));
    }

    public static function conformTicketUrl(int $idTicket): string
    {
        return preg_replace('#/verify$#', '/conform', self::markTicketVerifiedUrl($idTicket));
    }

    public static function client(): PendingRequest
    {
        $request = Http::timeout(30)->acceptJson();

        $apiKey = trim((string) config('unipalm.api_key', ''));

        if ($apiKey !== '') {
            $request = $request->withHeaders([
                'X-Verif-Api-Key' => $apiKey,
                'Authorization' => 'Bearer '.$apiKey,
            ]);
        }

        return $request;
    }
}
