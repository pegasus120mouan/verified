<?php

namespace Tests\Unit;

use App\Services\TicketFieldMatcher;
use PHPUnit\Framework\TestCase;

class TicketFieldMatcherTest extends TestCase
{
    public function test_matching_fields_produce_no_mismatch(): void
    {
        $matcher = new TicketFieldMatcher;

        $keys = $matcher->mismatchKeys($this->ticket(), [
            'id_agent' => 12,
            'vehicule_id' => 44,
            'date_ticket' => '2026-10-09',
            'poids' => '25000',
        ]);

        $this->assertSame([], $keys);
    }

    public function test_each_different_field_is_reported(): void
    {
        $matcher = new TicketFieldMatcher;

        $keys = $matcher->mismatchKeys($this->ticket(), [
            'id_agent' => 9,
            'vehicule_id' => 3,
            'date_ticket' => '2026-10-08',
            'poids' => '1800',
        ]);

        $this->assertSame(['charge_de_mission', 'vehicule', 'date_ticket', 'poids'], $keys);
        $this->assertSame(
            'Les informations saisies ne correspondent pas à ce ticket : le chargé de mission, le véhicule, la date du ticket et le poids.',
            $matcher->message($keys)
        );
    }

    public function test_poids_accepts_spaces_comma_and_decimals(): void
    {
        $matcher = new TicketFieldMatcher;
        $ticket = $this->ticket();
        $ticket['poids'] = '5020.50';

        $keys = $matcher->mismatchKeys($ticket, [
            'id_agent' => 12,
            'vehicule_id' => 44,
            'date_ticket' => '2026-10-09',
            'poids' => '5 020,50',
        ]);

        $this->assertSame([], $keys);
    }

    /**
     * @return array<string, mixed>
     */
    private function ticket(): array
    {
        return [
            'id_agent' => 12,
            'vehicule_id' => 44,
            'date_ticket' => '2026-10-09',
            'poids' => 25000,
        ];
    }
}
