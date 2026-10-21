<?php

namespace App\Services;

class TicketFieldMatcher
{
    /**
     * @param  array<string, mixed>  $ticket
     * @param  array{id_agent: int, vehicule_id: int, date_ticket: string, poids: float|int|string}  $saisie
     * @return list<string>
     */
    public function mismatchKeys(array $ticket, array $saisie): array
    {
        $keys = [];

        if ((int) ($ticket['id_agent'] ?? 0) !== (int) $saisie['id_agent']) {
            $keys[] = 'charge_de_mission';
        }

        if ((int) ($ticket['vehicule_id'] ?? 0) !== (int) $saisie['vehicule_id']) {
            $keys[] = 'vehicule';
        }

        $ticketDate = substr((string) ($ticket['date_ticket'] ?? ''), 0, 10);
        if ($ticketDate === '' || $ticketDate !== $saisie['date_ticket']) {
            $keys[] = 'date_ticket';
        }

        if (! $this->poidsMatches($ticket['poids'] ?? null, $saisie['poids'])) {
            $keys[] = 'poids';
        }

        return $keys;
    }

    /**
     * @param  list<string>  $keys
     */
    public function message(array $keys): string
    {
        $labels = [
            'charge_de_mission' => 'le chargé de mission',
            'vehicule' => 'le véhicule',
            'date_ticket' => 'la date du ticket',
            'poids' => 'le poids',
        ];

        $parts = [];
        foreach ($keys as $key) {
            if (isset($labels[$key])) {
                $parts[] = $labels[$key];
            }
        }

        if ($parts === []) {
            return 'Les informations saisies ne correspondent pas à ce ticket.';
        }

        if (count($parts) === 1) {
            return 'Les informations saisies ne correspondent pas à ce ticket : '.$parts[0].'.';
        }

        $last = array_pop($parts);

        return 'Les informations saisies ne correspondent pas à ce ticket : '.implode(', ', $parts).' et '.$last.'.';
    }

    private function poidsMatches(mixed $stored, mixed $given): bool
    {
        $expected = $this->toFloat($stored);
        $actual = $this->toFloat($given);

        if ($expected === null || $actual === null) {
            return false;
        }

        return abs($expected - $actual) < 0.001;
    }

    private function toFloat(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $raw = str_replace(["\u{00A0}", ' '], '', trim((string) $value));
        $raw = str_replace(',', '.', $raw);

        if ($raw === '' || ! is_numeric($raw)) {
            return null;
        }

        return (float) $raw;
    }
}
