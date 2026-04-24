<?php

namespace App\Notifications;

use App\Models\Candidature;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCandidatureNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Candidature $candidature)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'candidature_id' => $this->candidature->id,
            'offre_id' => $this->candidature->offre_emploi_id,
            'offre_titre' => $this->candidature->offre?->titre,
            'nom' => $this->candidature->nom,
            'email' => $this->candidature->email,
            'message' => 'Nouvelle candidature reçue pour une offre.',
        ];
    }
}
