<?php

namespace App\Mail;

use App\Models\Boutique;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BoutiqueDecisionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Boutique $boutique,
        public string $decision, // 'valide' | 'rejete'
        public ?string $motif = null,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->decision === 'valide'
            ? "Votre dossier Planetech est validé — {$this->boutique->nom}"
            : "Mise à jour de votre dossier Planetech — {$this->boutique->nom}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.boutique-decision',
        );
    }
}