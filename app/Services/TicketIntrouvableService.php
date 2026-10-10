<?php

namespace App\Services;

use App\Models\TicketIntrouvable;
use App\Models\User;

class TicketIntrouvableService
{
    public function existsInDatabase(string $numero): bool
    {
        return TicketIntrouvable::findByNumero($numero) !== null;
    }

    public function removeIfExists(string $numero): bool
    {
        $record = TicketIntrouvable::findByNumero($numero);

        if ($record === null) {
            return false;
        }

        $record->delete();

        return true;
    }

    /**
     * Enregistre le ticket introuvable en base locale. Retourne true si nouvel enregistrement.
     */
    public function record(string $numero, ?int $idUsine, User $user, string $raison = 'not_found'): bool
    {
        return TicketIntrouvable::record($numero, $idUsine, (int) $user->id, $raison);
    }

    public function messageForExisting(string $numero): string
    {
        $record = TicketIntrouvable::findByNumero($numero);

        if ($record === null) {
            return 'Ce numéro a déjà été signalé comme introuvable.';
        }

        $record->loadMissing('utilisateur');
        $par = $record->utilisateur?->full_name ?: $record->utilisateur?->login ?: 'un vérificateur';
        $date = $record->created_at?->format('d/m/Y H:i') ?? '';

        if ($record->raison === 'non_conforme') {
            $motif = trim((string) $record->motif);

            return 'Ce ticket a déjà été rejeté comme non conforme'
                .($date !== '' ? ' le '.$date : '')
                .' par '.$par
                .($motif !== '' ? ' ('.$motif.')' : '')
                .'.';
        }

        return 'Ce numéro a déjà été signalé comme introuvable'
            .($date !== '' ? ' le '.$date : '')
            .' par '.$par.'.';
    }
}
